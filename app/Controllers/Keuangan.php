<?php

namespace App\Controllers;

class Keuangan extends BaseController
{

    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelKeuangan = new \App\Models\KeuanganModel();
    }

    public function index()
    {
        $model = $this->modelKeuangan;
        $check = $model->checkAlreadyExist(date('m'), date('Y'));
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => '',
            'child' => 'Laporan Keuangan',
            'js' => base_url('/assets/mycustomjs/keuangan.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Laporan Keuangan untuk bulan ini';
        }
        return view('administrator/laporan_keuangan/v_keuangan', $data);
    }

    public function store()
    {
        $model = $this->modelKeuangan;
        $check = $model->checkAlreadyExist($this->request->getPost('semester'), $this->request->getPost('tahun'));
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
                    'semester' => $this->request->getPost('semester'),
                    'tahun' => $this->request->getPost('tahun'),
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
        $model = $this->modelKeuangan;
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
        $model = $this->modelKeuangan;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                // 'semester' => $this->request->getPost('semester'),
                'tahun' => $this->request->getPost('tahun'),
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

    public function destroy()
    {
        $model = $this->modelKeuangan;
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
        $model = $this->modelKeuangan;
        $where = ['id !=' => 0];
        $column_order   = array('', 'semester', 'tahun', 'laporan');
        $column_search  = array('semester', 'tahun', 'laporan');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('keuangan', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->semester;
            $row[]  = $lists->tahun;
            $row[]  = $lists->laporan;
            $row[]  = "<button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('keuangan', $where),
            "recordsFiltered" => $model->count_filtered('keuangan', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }
}
