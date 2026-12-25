<?php

namespace App\Controllers;

class Calk extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelCalk = new \App\Models\CalkModel();
        $this->modelCalkDetail = new \App\Models\CalkDetailModel();
    }

    public function index()
    {
        $model = $this->modelCalk;
        $check = $model->checkAlreadyExist(date('Y')-1);
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'CALK',
            'js' => base_url('/assets/mycustomjs/calk.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap tahun.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi CALK untuk Tahun ' . (date('Y') - 1);
        }
        return view('administrator/laporan/calk/v_calk', $data);
    }

    public function store()
    {
        $model = $this->modelCalk;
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
        $model = $this->modelCalk;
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
        $model = $this->modelCalk;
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
        $model = $this->modelCalk;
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
        $model = $this->modelCalk;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('calk', $column_order, $column_search, $order, $where);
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
            "recordsTotal" => $model->count_all('calk', $where),
            "recordsFiltered" => $model->count_filtered('calk', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_calk)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'CALK',
            'js' => base_url('/assets/mycustomjs/calk.js'),
            'id_calk' => $id_calk,
            'calk' => $this->modelCalk->get($id_calk),
            'row' => $this->modelCalkDetail->get($id_calk)
        ];
        return view('administrator/laporan/calk/v_calk_detail', $data);
    }

    public function tambah()
    {
        $validation = \Config\Services::validation();
        if (!$this->validate([
            /* 'dipa' => [
                'rules' => "required|is_unique[calk_detail.dipa]",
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
            return redirect()->to(site_url('calk/detail/' . $this->request->getPost('id_calk')));
        } else {
            $data = [
                'id_calk' => $this->request->getPost('id_calk'),
                'dipa' => $this->request->getPost('dipa'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelCalkDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil ditambah');
            return redirect()->to(site_url('calk/detail/' . $this->request->getPost('id_calk')));
        }
    }

    public function ubah()
    {
        $validation = \Config\Services::validation();
        $id = $this->request->getPost('id');
        if (!$this->validate([
            /* 'dipa' => [
                'rules' => "required|is_unique[calk_detail.dipa,id,$id]",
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
            return redirect()->to(site_url('calk/detail/' . $this->request->getPost('id_calk')));
        } else {
            $data = [
                'id' => $this->request->getPost('id'),
                'id_calk' => $this->request->getPost('id_calk'),
                'dipa' => $this->request->getPost('dipa'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelCalkDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil diubah');
            return redirect()->to(site_url('calk/detail/' . $this->request->getPost('id_calk')));
        }
    }

    public function hapus($id)
    {
        $this->modelCalkDetail->delete($id);
        return redirect()->to(site_url('calk'));
    }
}
