<?php

namespace App\Controllers;

class Tahunan extends BaseController
{

    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelTahunan = new \App\Models\TahunanModel();
    }

    public function index()
    {
        $model = $this->modelTahunan;
        $check = $model->checkAlreadyExist(date('Y'));
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'Laporan Tahunan',
            'js' => base_url('/assets/mycustomjs/tahunan.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap tahun.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Laporan Tahunan untuk tahun ' . (date('Y') - 1);
        }
        return view('administrator/laporan/laporan_tahunan/v_tahunan', $data);
    }

    public function store()
    {
        $model = $this->modelTahunan;
        $validation = \Config\Services::validation();
        if ($this->request->isAJAX()) {
            if (!$this->validate([
                'tahun' => [
                    'rules' => 'required|is_unique[tahunan.tahun]',
                    'errors' => [
                        'required' => 'Tahun tidak boleh kosong',
                        'is_unique' => 'Data sudah pernah dibuat'
                    ]
                ],
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama tidak boleh kosong'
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
                foreach ($errors as $key => $value) {
                    $error[] = $value;
                }
                $this->output['sukses'] = false;
                $this->output['pesan']  = $error;
                echo json_encode($this->output);
            } else {
                $data = [
                    'tahun' => $this->request->getPost('tahun'),
                    'nama' => $this->request->getPost('nama'),
                    'laporan' => $this->request->getPost('laporan')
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
        $model = $this->modelTahunan;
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
        $model = $this->modelTahunan;
        $validation = \Config\Services::validation();
        $id = $this->request->getVar('id');
        if ($this->request->isAJAX()) {
            if (!$this->validate([
                'tahun' => [
                    'rules' => "required|is_unique[tahunan.tahun,id,$id]",
                    'errors' => [
                        'required' => 'Tahun tidak boleh kosong',
                        'is_unique' => 'Data sudah pernah dibuat'
                    ]
                ],
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama tidak boleh kosong'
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
                foreach ($errors as $key => $value) {
                    $error[] = $value;
                }
                $this->output['sukses'] = false;
                $this->output['pesan']  = $error;
                echo json_encode($this->output);
            } else {
                $data = [
                    'id' => $this->request->getVar('id'),
                    'tahun' => $this->request->getPost('tahun'),
                    'nama' => $this->request->getPost('nama'),
                    'laporan' => $this->request->getPost('laporan')
                ];
                $simpan = $model->save($data);
                if ($simpan) {
                    $this->output['sukses'] = true;
                    $this->output['pesan']  = 'Data diupdate';
                }
                echo json_encode($this->output);
            }
        }
    }

    public function destroy()
    {
        $model = $this->modelTahunan;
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
        $model = $this->modelTahunan;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun', 'nama', 'laporan');
        $column_search  = array('tahun', 'nama', 'laporan');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('tahunan', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->tahun;
            $row[]  = $lists->nama;
            $row[]  = $lists->laporan;
            $row[]  = "<button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('tahunan', $where),
            "recordsFiltered" => $model->count_filtered('tahunan', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }
}
