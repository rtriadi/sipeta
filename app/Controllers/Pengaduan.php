<?php

namespace App\Controllers;

class Pengaduan extends BaseController
{

    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelPengaduan = new \App\Models\PengaduanModel();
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
        $model = $this->modelPengaduan;
        $check = $model->checkAlreadyExist($bulan[(int)$pecahkan[1]], $pecahkan[0]);
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'Laporan Pelayanan Pengaduan',
            'js' => base_url('/assets/mycustomjs/pengaduan.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Pengaduan untuk bulan ini';
        }
        return view('administrator/laporan/laporan_pelayanan_pengaduan/v_pengaduan', $data);
    }

    public function store()
    {
        /* if ($this->validate([
            'bulan' => [
                'label' => 'Bulan',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'tahun' => [
                'label' => 'Tahun',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'jumlah_pengaduan' => [
                'label' => 'Jumlah Pengaduan',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'jumlah_tindak_lanjut' => [
                'label' => 'Jumlah Tindak Lanjut',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'hakim' => [
                'label' => 'Hakim',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'non_hakim' => [
                'label' => 'Non-Hakim',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
            'ket' => [
                'label' => 'Keterangan',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi',
                ]
            ],
        ])) { */
        $model = $this->modelPengaduan;
        $check = $model->checkAlreadyExist($this->request->getPost('bulan'), $this->request->getPost('tahun'));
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
                    'jumlah_pengaduan' => $this->request->getPost('jumlah_pengaduan'),
                    'jumlah_tindak_lanjut' => $this->request->getPost('jumlah_tindak_lanjut'),
                    'hakim' => $this->request->getPost('hakim'),
                    'non_hakim' => $this->request->getPost('non_hakim'),
                    'ket' => $this->request->getPost('ket')
                ];
                $simpan = $model->save($data);
                if ($simpan) {
                    $this->output['sukses'] = true;
                    $this->output['pesan']  = 'Data distore';
                }
                echo json_encode($this->output);
            }
        }
        /* } else {
            echo json_encode('');
        } */
    }

    public function edit()
    {
        $model = $this->modelPengaduan;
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
        $model = $this->modelPengaduan;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                /* 'bulan' => $this->request->getPost('bulan'),
                'tahun' => $this->request->getPost('tahun'), */
                'jumlah_pengaduan' => $this->request->getPost('jumlah_pengaduan'),
                'jumlah_tindak_lanjut' => $this->request->getPost('jumlah_tindak_lanjut'),
                'hakim' => $this->request->getPost('hakim'),
                'non_hakim' => $this->request->getPost('non_hakim'),
                'ket' => $this->request->getPost('ket')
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
        $model = $this->modelPengaduan;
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
        $model = $this->modelPengaduan;
        $where = ['id !=' => 0];
        $column_order   = array('', 'bulan', 'tahun', 'jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket');
        $column_search  = array('bulan', 'tahun', 'jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('pengaduan', $column_order, $column_search, $order, $where);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $lists) {
            $no++;
            $row    = array();
            $row[]  = $no;
            $row[]  = $lists->bulan;
            $row[]  = $lists->tahun;
            $row[]  = $lists->jumlah_pengaduan;
            $row[]  = $lists->jumlah_tindak_lanjut;
            $row[]  = $lists->hakim;
            $row[]  = $lists->non_hakim;
            $row[]  = $lists->ket;
            $row[]  = "<button type='button' class='btn btn-sm btn-warning' onclick='edit(" . $lists->id . ")'><i class='fa fa-pencil'></i> Edit</button> <button type='button' class='btn btn-sm btn-danger' onclick='hapus(" . $lists->id . ")'><i class='fa fa-trash'></i> Hapus</button>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $model->count_all('pengaduan', $where),
            "recordsFiltered" => $model->count_filtered('pengaduan', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }
}
