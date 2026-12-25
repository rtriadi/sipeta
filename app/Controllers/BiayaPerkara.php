<?php

namespace App\Controllers;

class BiayaPerkara extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelBiayaPerkara = new \App\Models\BiayaPerkaraModel();
        $this->modelBiayaPerkaraDetail = new \App\Models\BiayaPerkaraDetailModel();
    }

    public function index()
    {
        $model = $this->modelBiayaPerkara;
        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        $check = $model->checkAlreadyExist(date('Y'), $bulan[date('m')]);

        $data = [
            'parent' => 'Laporan Keuangan Perkara',
            'child' => 'Laporan Biaya Perkara',
            'kbiaya_perkara' => $this->modelBiayaPerkara->findAll(),
            'js' => base_url('/assets/mycustomjs/biaya_perkara.js')
        ];
        if ($check == 1) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Biaya Perkara untuk Bulan ' . $bulan[date('m')] . ' Tahun ' . date('Y');
        }
        return view('administrator/laporan_keuangan_perkara/laporan_biaya_perkara/v_biaya_perkara', $data);
    }

    public function store()
    {
        $model = $this->modelBiayaPerkara;
        $check = $model->checkAlreadyExist($this->request->getPost('tahun'), null);
        if ($this->request->isAJAX()) {
            if ($check == 1) {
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
        $model = $this->modelBiayaPerkara;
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
        $model = $this->modelBiayaPerkara;
        if ($this->request->isAJAX()) {
            $data = [
                'id' => $this->request->getVar('id'),
                'tahun' => $this->request->getPost('tahun')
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
        $model = $this->modelBiayaPerkara;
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
        $model = $this->modelBiayaPerkara;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('biaya_perkara', $column_order, $column_search, $order, $where);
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
            "recordsTotal" => $model->count_all('biaya_perkara', $where),
            "recordsFiltered" => $model->count_filtered('biaya_perkara', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_biaya_perkara)
    {
        $data = [
            'parent' => 'Laporan Keuangan Perkara',
            'child' => 'Laporan Biaya Perkara',
            'js' => base_url('/assets/mycustomjs/biaya_perkara.js'),
            'id_biaya_perkara' => $id_biaya_perkara,
            'biaya_perkara' => $this->modelBiayaPerkara->get($id_biaya_perkara),
            'row' => $this->modelBiayaPerkaraDetail->get($id_biaya_perkara)
        ];
        return view('administrator/laporan_keuangan_perkara/laporan_biaya_perkara/v_biaya_perkara_detail', $data);
    }

    public function tambah()
    {
        $validation = \Config\Services::validation();
        if (!$this->validate([
            'bulan' => [
                'rules' => "required",
                'errors' => [
                    'required' => 'Bulan tidak boleh kosong',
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
            return redirect()->to(site_url('biayaperkara/detail/' . $this->request->getPost('id_biaya_perkara')));
        } else {
            $data = [
                'id_biaya_perkara' => $this->request->getPost('id_biaya_perkara'),
                'bulan' => $this->request->getPost('bulan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelBiayaPerkaraDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil ditambah');
            return redirect()->to(site_url('biayaperkara/detail/' . $this->request->getPost('id_biaya_perkara')));
        }
    }

    public function ubah()
    {
        $validation = \Config\Services::validation();
        $id = $this->request->getPost('id');
        if (!$this->validate([
            'bulan' => [
                'rules' => "required",
                'errors' => [
                    'required' => 'Bulan tidak boleh kosong',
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
            return redirect()->to(site_url('biayaperkara/detail/' . $this->request->getPost('id_biaya_perkara')));
        } else {
            $data = [
                'id' => $this->request->getPost('id'),
                'id_biaya_perkara' => $this->request->getPost('id_biaya_perkara'),
                'bulan' => $this->request->getPost('bulan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelBiayaPerkaraDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil diubah');
            return redirect()->to(site_url('biayaperkara/detail/' . $this->request->getPost('id_biaya_perkara')));
        }
    }

    public function hapus($id)
    {
        $this->modelBiayaPerkaraDetail->delete($id);
        return redirect()->to(site_url('biayaperkara'));
    }
}
