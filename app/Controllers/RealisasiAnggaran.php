<?php

namespace App\Controllers;

class RealisasiAnggaran extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelRealisasiAnggaran = new \App\Models\RealisasiAnggaranModel();
        $this->modelRealisasiAnggaranDetail = new \App\Models\RealisasiAnggaranDetailModel();
    }

    public function index()
    {
        $bulan = array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        );
        $pecahkan = explode('-', date('Y-m-d'));

        $model = $this->modelRealisasiAnggaran;
        $check = $model->checkAlreadyExist($bulan[(int)$pecahkan[1]], $pecahkan[0], null, null, null);
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan Realisasi Anggaran',
            'child' => 'Realisasi Anggaran',
            'js' => base_url('/assets/mycustomjs/realisasi_anggaran.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Realisasi Anggaran untuk bulan ini';
        }
        return view('administrator/laporan/laporan_realisasi_anggaran/v_realisasi_anggaran', $data);
    }

    public function store()
    {
        $model = $this->modelRealisasiAnggaran;
        $check = $model->checkAlreadyExist($this->request->getPost('bulan'), $this->request->getPost('tahun'), $this->request->getPost('satuan_kerja'), $this->request->getPost('k_l'), $this->request->getPost('unit_organisasi'));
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
                    'bulan' => $this->request->getPost('bulan'),
                    'tahun' => $this->request->getPost('tahun'),
                    'satuan_kerja' => $this->request->getPost('satuan_kerja'),
                    'k_l' => $this->request->getPost('k_l'),
                    'unit_organisasi' => $this->request->getPost('unit_organisasi')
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
        $model = $this->modelRealisasiAnggaran;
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
        $model = $this->modelRealisasiAnggaran;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                /* 'bulan' => $this->request->getPost('bulan'),
                'tahun' => $this->request->getPost('tahun'), */
                'satuan_kerja' => $this->request->getPost('satuan_kerja'),
                'k_l' => $this->request->getPost('k_l'),
                'unit_organisasi' => $this->request->getPost('unit_organisasi')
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
        $model = $this->modelRealisasiAnggaran;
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
        $model = $this->modelRealisasiAnggaran;
        $where = ['id !=' => 0];
        $column_order   = array('', 'bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi');
        $column_search  = array('bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('realisasi_anggaran', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->bulan;
            $row[]  = $lists->tahun;
            $row[]  = $lists->satuan_kerja;
            $row[]  = $lists->k_l;
            $row[]  = $lists->unit_organisasi;
            $row[]  = "<button type='button' class='btn btn-sm btn-info' onclick='detail(" . $lists->id . ")'><i class='fa fa-eye'></i> Detail</button> <button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('realisasi_anggaran', $where),
            "recordsFiltered" => $model->count_filtered('realisasi_anggaran', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_realisasi_anggaran)
    {
        $data = [
            'parent' => 'Laporan Realisasi Anggaran',
            'child' => 'Realisasi Anggaran',
            'id_realisasi_anggaran' => $id_realisasi_anggaran,
            'realisasi_anggaran' => $this->modelRealisasiAnggaran->get($id_realisasi_anggaran),
            'row' => $this->modelRealisasiAnggaranDetail->get($id_realisasi_anggaran),
            'js' => ''
        ];
        return view('administrator/laporan/laporan_realisasi_anggaran/v_realisasi_anggaran_detail', $data);
    }

    public function delete($id)
    {
        $this->modelRealisasiAnggaranDetail->delete($id);
        return redirect()->to(site_url('realisasianggaran'));
    }

    public function importExcel($id_realisasi_anggaran)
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

                $inserdata[$i]['uraian_belanja'] = $value[0];
                $inserdata[$i]['pagu_dipa'] = $value[1];
                $inserdata[$i]['realisasi_sd_bulan_lalu_rp'] = $value[2];
                $inserdata[$i]['realisasi_sd_bulan_lalu_persen'] = $value[3];
                $inserdata[$i]['realisasi_bulan_ini_rp'] = $value[4];
                $inserdata[$i]['realisasi_bulan_ini_persen'] = $value[5];
                $inserdata[$i]['realisasi_sd_bulan_ini_rp'] = $value[6];
                $inserdata[$i]['realisasi_sd_bulan_ini_persen'] = $value[7];
                $inserdata[$i]['sisa_dana_sd_bulan_ini_rp'] = $value[8];
                $inserdata[$i]['sisa_dana_sd_bulan_ini_persen'] = $value[9];
                $i++;
            }

            foreach ($inserdata as $dt) {
                $data = [
                    'id_realisasi_anggaran' => $id_realisasi_anggaran,
                    'uraian_belanja' => $dt['uraian_belanja'],
                    'pagu_dipa' => $dt['pagu_dipa'],
                    'realisasi_sd_bulan_lalu_rp' => $dt['realisasi_sd_bulan_lalu_rp'],
                    'realisasi_sd_bulan_lalu_persen' => $dt['realisasi_sd_bulan_lalu_persen'],
                    'realisasi_bulan_ini_rp' => $dt['realisasi_bulan_ini_rp'],
                    'realisasi_bulan_ini_persen' => $dt['realisasi_bulan_ini_persen'],
                    'realisasi_sd_bulan_ini_rp' => $dt['realisasi_sd_bulan_ini_rp'],
                    'realisasi_sd_bulan_ini_persen' => $dt['realisasi_sd_bulan_ini_persen'],
                    'sisa_dana_sd_bulan_ini_rp' => $dt['sisa_dana_sd_bulan_ini_rp'],
                    'sisa_dana_sd_bulan_ini_persen' => $dt['sisa_dana_sd_bulan_ini_persen']
                ];
                $inserts = $this->modelRealisasiAnggaranDetail->insert($data);
                if ($inserts) {
                    $insert++;
                }
            }
            session()->setFlashdata('pesan', 'Insert = ' . $insert . ' Update = ' . $update);
            return redirect()->to(base_url('/realisasianggaran'));
        }
    }
}
