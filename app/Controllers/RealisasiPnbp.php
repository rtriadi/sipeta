<?php

namespace App\Controllers;

class RealisasiPnbp extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelRealisasiPnbp = new \App\Models\RealisasiPnbpModel();
        $this->modelRealisasiPnbpDetail = new \App\Models\RealisasiPnbpDetailModel();
    }

    public function index()
    {
        $model = $this->modelRealisasiPnbp;
        $check = $model->checkAlreadyExist(date('m'), date('Y'));
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'Realisasi PNBP',
            'js' => base_url('/assets/mycustomjs/realisasi_pnbp.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap 6 bulan / Semester.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Realisasi PNBP untuk Semester ini';
        }
        return view('administrator/laporan/realisasi_pnbp/v_realisasi_pnbp', $data);
    }

    public function store()
    {
        $model = $this->modelRealisasiPnbp;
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
        $model = $this->modelRealisasiPnbp;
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
        $model = $this->modelRealisasiPnbp;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                /* 'semester' => $this->request->getPost('semester'),
                'tahun' => $this->request->getPost('tahun'), */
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
        $model = $this->modelRealisasiPnbp;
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
        $model = $this->modelRealisasiPnbp;
        $where = ['id !=' => 0];
        $column_order   = array('', 'semester', 'tahun');
        $column_search  = array('semester', 'tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('realisasi_pnbp', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->semester;
            $row[]  = $lists->tahun;
            $row[]  = "<button type='button' class='btn btn-sm btn-info' onclick='detail(" . $lists->id . ")'><i class='fa fa-eye'></i> Detail</button> <button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('realisasi_pnbp', $where),
            "recordsFiltered" => $model->count_filtered('realisasi_pnbp', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_realisasi_pnbp)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'Realisasi PNBP',
            'id_realisasi_pnbp' => $id_realisasi_pnbp,
            'realisasi_pnbp' => $this->modelRealisasiPnbp->get($id_realisasi_pnbp),
            'row' => $this->modelRealisasiPnbpDetail->get($id_realisasi_pnbp),
            'js' => ''
        ];
        return view('administrator/laporan/realisasi_pnbp/v_realisasi_pnbp_detail', $data);
    }

    public function delete($id)
    {
        $this->modelRealisasiPnbpDetail->delete($id);
        return redirect()->to(site_url('realisasipnbp'));
    }

    public function importExcel($id_realisasi_pnbp)
    {
        $insert = 0;
        $update = 0;

        $validation =  \Config\Services::validation();
        $file = $this->request->getFile('fileexcel');

        $data = array(
            'fileexcel' => $file,
        );

        if ($validation->run($data, 'import') == FALSE) {

            session()->setFlashdata('errors', $validation->getErrors());
            return redirect()->to(base_url('keuanganperkara'));
        } else {

            // ambil extension dari file excel
            $extension = $file->getClientExtension();

            // format excel 2007 ke bawah
            if ('xls' == $extension) {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
                // format excel 2010 ke atas
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }
            $spreadsheet = $reader->load($file);
            $allDataInSheet = $spreadsheet->getActiveSheet()->toArray();
            $flag = true;
            $i = 0;
            foreach ($allDataInSheet as $value) {
                // lewati baris ke 0 pada file excel
                // dalam kasus ini, array ke 0 adalah para title
                if ($flag) {
                    $flag = false;
                    continue;
                }

                $inserdata[$i]['map'] = $value[0];
                $inserdata[$i]['uraian_jenis_pnbp'] = $value[1];
                $inserdata[$i]['umum'] = $value[2];
                $inserdata[$i]['fungsional'] = $value[3];
                $inserdata[$i]['jumlah'] = $value[4];
                $i++;
            }

            foreach ($inserdata as $dt) {
                $data = [
                    'id_realisasi_pnbp' => $id_realisasi_pnbp,
                    'map' => $dt['map'],
                    'uraian_jenis_pnbp' => $dt['uraian_jenis_pnbp'],
                    'umum' => $dt['umum'],
                    'fungsional' => $dt['fungsional'],
                    'jumlah' => $dt['jumlah']
                ];
                $inserts = $this->modelRealisasiPnbpDetail->insert($data);
                if ($inserts) {
                    $insert++;
                }
            }
            session()->setFlashdata('pesan', 'Insert = ' . $insert . ' Update = ' . $update);
            return redirect()->to(base_url('/realisasipnbp'));
        }
    }
}
