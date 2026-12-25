<?php

namespace App\Controllers;

class PermohonanInformasi extends BaseController
{

    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelPermohonanInformasi = new \App\Models\PermohonanInformasiModel();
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

        // variabel pecahkan 0 = tanggal
        // variabel pecahkan 1 = bulan
        // variabel pecahkan 2 = tahun

        //return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
        $model = $this->modelPermohonanInformasi;
        $check = $model->checkAlreadyExist($bulan[(int)$pecahkan[1]], $pecahkan[0], null, null);
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'Laporan Pelayanan Informasi Publik',
            'js' => base_url('/assets/mycustomjs/permohonan_informasi.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan. <br> Laporan Pelayanan Informasi Publik Memiliki 4 Jenis : <br> <ol><li>Biasa - Perkara</li><li>Biasa - Non-Perkara</li><li>Khusus - Perkara</li><li>Khusus - Non-Perkara</li></ol> Pastikan ke-empat jenis tersebut telah di input.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Laporan Pelayanan Informasi Publik untuk bulan ini';
        }
        return view('administrator/laporan/laporan_pelayanan_informasi_publik/v_permohonan_informasi', $data);
    }

    public function store()
    {
        $model = $this->modelPermohonanInformasi;
        $check = $model->checkAlreadyExist($this->request->getPost('bulan'), $this->request->getPost('tahun'), $this->request->getPost('prosedur_permohonan'), $this->request->getPost('jenis_informasi'));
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
                    'prosedur_permohonan' => $this->request->getPost('prosedur_permohonan'),
                    'jenis_informasi' => $this->request->getPost('jenis_informasi'),
                    'jumlah_permohonan' => $this->request->getPost('jumlah_permohonan'),
                    'waktu_rata2_pelayanan' => $this->request->getPost('waktu_rata2_pelayanan'),
                    'sepenuhnya' => $this->request->getPost('sepenuhnya'),
                    'sebagian' => $this->request->getPost('sebagian'),
                    'jumlah_permohonan_ditolak' => $this->request->getPost('jumlah_permohonan_ditolak'),
                    'rahasia' => $this->request->getPost('rahasia'),
                    'belum_selesai' => $this->request->getPost('belum_selesai'),
                    'lainnya' => $this->request->getPost('lainnya')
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

    public function edit($id)
    {
        $model = $this->modelPermohonanInformasi;
        if ($this->request->isAJAX()) {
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
        $model = $this->modelPermohonanInformasi;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                /* 'bulan' => $this->request->getPost('bulan'),
                'tahun' => $this->request->getPost('tahun'),
                'prosedur_permohonan' => $this->request->getPost('prosedur_permohonan'),
                'jenis_informasi' => $this->request->getPost('jenis_informasi'), */
                'jumlah_permohonan' => $this->request->getPost('jumlah_permohonan'),
                'waktu_rata2_pelayanan' => $this->request->getPost('waktu_rata2_pelayanan'),
                'sepenuhnya' => $this->request->getPost('sepenuhnya'),
                'sebagian' => $this->request->getPost('sebagian'),
                'jumlah_permohonan_ditolak' => $this->request->getPost('jumlah_permohonan_ditolak'),
                'rahasia' => $this->request->getPost('rahasia'),
                'belum_selesai' => $this->request->getPost('belum_selesai'),
                'lainnya' => $this->request->getPost('lainnya')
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
        $model = $this->modelPermohonanInformasi;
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
        $model = $this->modelPermohonanInformasi;
        $where = ['id !=' => 0];
        $column_order   = array('', 'bulan', 'tahun', 'prosedur_permohonan', 'jenis_informasi');
        $column_search  = array('bulan', 'tahun', 'prosedur_permohonan', 'jenis_informasi');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('permohonan_informasi', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->bulan;
            $row[]  = $lists->tahun;
            $row[]  = $lists->prosedur_permohonan;
            $row[]  = $lists->jenis_informasi;
            $row[]  = "<button type='button' class='btn btn-sm btn-info' onclick='detail(" . $lists->id . ")'><i class='fa fa-eye'></i> Detail</button> <button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('permohonan_informasi', $where),
            "recordsFiltered" => $model->count_filtered('permohonan_informasi', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }
}
