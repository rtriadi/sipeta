<?php

namespace App\Controllers;

class InformasiPublik extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelInformasiPublik = new \App\Models\InformasiPublikModel();
        $this->modelInformasiPublikDetail = new \App\Models\InformasiPublikDetailModel();
    }

    public function index()
    {
        $model = $this->modelInformasiPublik;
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
        $check = $model->checkAlreadyExist(date('Y'), $bulan[date('m')-1]);

        $data = [
            'parent' => 'Laporan',
            'child' => 'Laporan Pelayanan Informasi Publik',
            'informasi_publik' => $this->modelInformasiPublik->findAll(),
            'js' => base_url('/assets/mycustomjs/informasi_publik.js')
        ];
        if ($check == 1) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap bulan.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi Publik untuk Bulan ' . $bulan[date('m')] . ' Tahun ' . date('Y');
        }
        return view('administrator/laporan/laporan_informasi_publik/v_informasi_publik', $data);
    }

    public function store()
    {
        $model = $this->modelInformasiPublik;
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
        $model = $this->modelInformasiPublik;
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
        $model = $this->modelInformasiPublik;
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
        $model = $this->modelInformasiPublik;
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
        $model = $this->modelInformasiPublik;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('informasi_publik', $column_order, $column_search, $order, $where);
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
            "recordsTotal" => $model->count_all('informasi_publik', $where),
            "recordsFiltered" => $model->count_filtered('informasi_publik', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_informasi_publik)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'Laporan Pelayanan Informasi Publik',
            'js' => base_url('/assets/mycustomjs/informasi_publik.js'),
            'id_informasi_publik' => $id_informasi_publik,
            'informasi_publik' => $this->modelInformasiPublik->get($id_informasi_publik),
            'row' => $this->modelInformasiPublikDetail->get($id_informasi_publik)
        ];
        return view('administrator/laporan/laporan_informasi_publik/v_informasi_publik_detail', $data);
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
            return redirect()->to(site_url('informasipublik/detail/' . $this->request->getPost('id_informasi_publik')));
        } else {
            $data = [
                'id_informasi_publik' => $this->request->getPost('id_informasi_publik'),
                'bulan' => $this->request->getPost('bulan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelInformasiPublikDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil ditambah');
            return redirect()->to(site_url('informasipublik/detail/' . $this->request->getPost('id_informasi_publik')));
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
            return redirect()->to(site_url('informasipublik/detail/' . $this->request->getPost('id_informasi_publik')));
        } else {
            $data = [
                'id' => $this->request->getPost('id'),
                'id_informasi_publik' => $this->request->getPost('id_informasi_publik'),
                'bulan' => $this->request->getPost('bulan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelInformasiPublikDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil diubah');
            return redirect()->to(site_url('informasipublik/detail/' . $this->request->getPost('id_informasi_publik')));
        }
    }

    public function hapus($id)
    {
        $this->modelInformasiPublikDetail->delete($id);
        return redirect()->to(site_url('informasipublik'));
    }
}
