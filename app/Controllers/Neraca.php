<?php

namespace App\Controllers;

class Neraca extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelNeraca = new \App\Models\NeracaModel();
        $this->modelNeracaDetail = new \App\Models\NeracaDetailModel();
    }

    public function index()
    {
        $model = $this->modelNeraca;
        $check = $model->checkAlreadyExist(date('Y')-1);
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'Neraca',
            'js' => base_url('/assets/mycustomjs/neraca.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap tahun.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Neraca untuk Tahun ' . (date('Y') - 1);
        }
        return view('administrator/laporan/neraca/v_neraca', $data);
    }

    public function store()
    {
        $model = $this->modelNeraca;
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
        $model = $this->modelNeraca;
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
        $model = $this->modelNeraca;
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
        $model = $this->modelNeraca;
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
        $model = $this->modelNeraca;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('neraca', $column_order, $column_search, $order, $where);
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
            "recordsTotal" => $model->count_all('neraca', $where),
            "recordsFiltered" => $model->count_filtered('neraca', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_neraca)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'Neraca',
            'js' => base_url('/assets/mycustomjs/neraca.js'),
            'id_neraca' => $id_neraca,
            'neraca' => $this->modelNeraca->get($id_neraca),
            'row' => $this->modelNeracaDetail->get($id_neraca)
        ];
        return view('administrator/laporan/neraca/v_neraca_detail', $data);
    }

    public function tambah()
    {
        $data = [
            'id_neraca' => $this->request->getPost('id_neraca'),
            'dipa' => $this->request->getPost('dipa'),
            'bulan' => $this->request->getPost('bulan'),
            'laporan' => $this->request->getPost('laporan')
        ];
        $this->modelNeracaDetail->save($data);
        session()->setFlashdata('pesan', 'Data berhasil ditambah');
        return redirect()->to(site_url('neraca/detail/' . $this->request->getPost('id_neraca')));
    }

    public function ubah()
    {
        $data = [
            'id' => $this->request->getPost('id'),
            'id_neraca' => $this->request->getPost('id_neraca'),
            'dipa' => $this->request->getPost('dipa'),
            'bulan' => $this->request->getPost('bulan'),
            'laporan' => $this->request->getPost('laporan')
        ];
        $this->modelNeracaDetail->save($data);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(site_url('neraca/detail/' . $this->request->getPost('id_neraca')));
    }

    public function hapus($id)
    {
        $this->modelNeracaDetail->delete($id);
        return redirect()->to(site_url('neraca'));
    }
}
