<?php

namespace App\Controllers;

class Rkakl extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelRkakl = new \App\Models\RkaklModel();
        $this->modelRkaklDetail = new \App\Models\RkaklDetailModel();
    }

    public function index()
    {
        $model = $this->modelRkakl;
        $check = $model->checkAlreadyExist(date('Y'));
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'RKAK-L',
            'js' => base_url('/assets/mycustomjs/rkakl.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap tahun.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi RKAK-L untuk Tahun ini';
        }
        return view('administrator/laporan/rkakl/v_rkakl', $data);
    }

    public function store()
    {
        $model = $this->modelRkakl;
        $check = $model->checkAlreadyExist($this->request->getPost('tahun'));
        if ($this->request->isAJAX()) {
            $counter = 0;
            foreach ($check as $key => $value) {
                $counter++;
            }
            if ($counter > 0) {
                $this->output['sukses'] = false;
                $this->output['pesan']  = 'Data ditemukan';
                echo json_encode($this->output);
            } else {
                $data = [
                    'tahun' => $this->request->getPost('tahun')
                ];
                $simpan = $model->save($data);
                if ($simpan) {
                    $this->output['sukses'] = true;
                    $this->output['pesan']  = 'Data distore';
                }
                echo json_encode($this->output);
            }
        }
    }

    public function edit()
    {
        $model = $this->modelRkakl;
        if ($this->request->isAJAX()) {
            $id = $this->request->getVar('id');
            $result = $model->get($id);
            if ($result) {
                $this->output['sukses'] = true;
                $this->output['pesan']  = 'Data ditemukan';
                $this->output['data']   = $result;
            }
            echo json_encode($this->output);
        }
    }

    public function update()
    {
        $model = $this->modelRkakl;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                /* 'tahun' => $this->request->getPost('tahun'), */
            ];
            $simpan = $model->save($data);
            if ($simpan) {
                $this->output['sukses'] = true;
                $this->output['pesan']  = 'Data diupdate';
            }
            echo json_encode($this->output);
        }
    }

    public function destroy()
    {
        $model = $this->modelRkakl;
        if ($this->request->isAJAX()) {
            $id = $this->request->getVar('id');
            $hapus = $model->delete($id);
            if ($hapus) {
                $this->output['sukses'] = true;
                $this->output['pesan']  = 'Data telah dihapus';
            }
            echo json_encode($this->output);
        }
    }

    public function show()
    {
        $model = $this->modelRkakl;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('rkakl', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->tahun;
            $row[]  = "<button type='button' class='btn btn-sm btn-info' onclick='detail(" . $lists->id . ")'><i class='fa fa-eye'></i> Detail</button> <button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('rkakl', $where),
            "recordsFiltered" => $model->count_filtered('rkakl', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_rkakl)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'RKAK-L',
            'js' => base_url('/assets/mycustomjs/rkakl.js'),
            'id_rkakl' => $id_rkakl,
            'rkakl' => $this->modelRkakl->get($id_rkakl),
            'row' => $this->modelRkaklDetail->get($id_rkakl)
        ];
        return view('administrator/laporan/rkakl/v_rkakl_detail', $data);
    }

    public function tambah()
    {
        $validation = \Config\Services::validation();
        if (!$this->validate([
            /* 'dipa' => [
                'rules' => "required|is_unique[rkakl_detail.dipa]",
                'errors' => [
                    'required' => 'Dipa tidak boleh kosong',
                    'is_unique' => 'Data sudah pernah dibuat'
                ]
            ], */
            'dipa' => [
                'rules' => "required",
                'errors' => [
                    'required' => 'Dipa tidak boleh kosong',
                    'is_unique' => 'Data sudah pernah dibuat'
                ]
            ],
            'laporan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Laporan tidak boleh kosong'
                ]
            ]
        ])) {
            $errors = $validation->getErrors();
            session()->setFlashdata('errors', $errors);
            return redirect()->to(site_url('rkakl/detail/' . $this->request->getPost('id_rkakl')));
        } else {
            $data = [
                'id_rkakl' => $this->request->getPost('id_rkakl'),
                'dipa' => $this->request->getPost('dipa'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelRkaklDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil ditambah');
            return redirect()->to(site_url('rkakl/detail/' . $this->request->getPost('id_rkakl')));
        }
    }

    public function ubah()
    {
        $validation = \Config\Services::validation();
        $id = $this->request->getPost('id');
        if (!$this->validate([
            /* 'dipa' => [
                'rules' => "required|is_unique[rkakl_detail.dipa,id,$id]",
                'errors' => [
                    'required' => 'Dipa tidak boleh kosong',
                    'is_unique' => 'Data sudah pernah dibuat'
                ]
            ], */
            'dipa' => [
                'rules' => "required",
                'errors' => [
                    'required' => 'Dipa tidak boleh kosong',
                    'is_unique' => 'Data sudah pernah dibuat'
                ]
            ],
            'laporan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Laporan tidak boleh kosong'
                ]
            ]
        ])) {
            $errors = $validation->getErrors();
            session()->setFlashdata('errors', $errors);
            return redirect()->to(site_url('rkakl/detail/' . $this->request->getPost('id_rkakl')));
        } else {
            $data = [
                'id' => $this->request->getPost('id'),
                'id_rkakl' => $this->request->getPost('id_rkakl'),
                'dipa' => $this->request->getPost('dipa'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelRkaklDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil diubah');
            return redirect()->to(site_url('rkakl/detail/' . $this->request->getPost('id_rkakl')));
        }
    }

    public function hapus($id)
    {
        $this->modelRkaklDetail->delete($id);
        return redirect()->to(site_url('rkakl'));
    }
}
