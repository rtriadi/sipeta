<?php

namespace App\Controllers;

class Lhkpn extends BaseController
{
    public $model;
    public $output = [
        'sukses'    => false,
        'pesan'     => '',
        'data'      => []
    ];

    public function __construct()
    {
        $this->modelLhkpn = new \App\Models\LhkpnModel();
        $this->modelLhkpnDetail = new \App\Models\LhkpnDetailModel();
    }

    public function index()
    {
        $model = $this->modelLhkpn;
        $check = $model->checkAlreadyExist(date('Y'));
        $counter = 0;
        foreach ($check as $key => $value) {
            $counter++;
        }

        $data = [
            'parent' => 'Laporan',
            'child' => 'LHKPN',
            'js' => base_url('/assets/mycustomjs/lhkpn.js')
        ];
        if ($counter > 0) {
            $data['callout'] = 'callout-info';
            $data['description'] = 'Data di input secara berkala setiap tahun.';
        } else {
            $data['callout'] = 'callout-danger';
            $data['description'] = 'Belum ada data Informasi LHKPN untuk Tahun ' . (date('Y') - 1);
        }
        return view('administrator/laporan/lhkpn/v_lhkpn', $data);
    }

    public function store()
    {
        $model = $this->modelLhkpn;
        $check = $model->checkAlreadyExist($this->request->getPost('tahun') + 1);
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
        $model = $this->modelLhkpn;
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
        $model = $this->modelLhkpn;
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
        $model = $this->modelLhkpn;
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
        $model = $this->modelLhkpn;
        $where = ['id !=' => 0];
        $column_order   = array('', 'tahun');
        $column_search  = array('tahun');
        $order = array('id' => 'DESC');
        $list = $model->get_datatables('lhkpn', $column_order, $column_search, $order, $where);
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
            "recordsTotal" => $model->count_all('lhkpn', $where),
            "recordsFiltered" => $model->count_filtered('lhkpn', $column_order, $column_search, $order, $where),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function detail($id_lhkpn)
    {
        $data = [
            'parent' => 'Laporan',
            'child' => 'LHKPN',
            'js' => '',
            'validation' => \Config\Services::validation(),
            'id_lhkpn' => $id_lhkpn,
            'lhkpn' => $this->modelLhkpn->get($id_lhkpn),
            'row' => $this->modelLhkpnDetail->get($id_lhkpn)
        ];
        return view('administrator/laporan/lhkpn/v_lhkpn_detail', $data);
    }

    public function tambah()
    {
        if (!$this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama tidak boleh kosong'
                ]
            ],
            'jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jabatan tidak boleh kosong'
                ]
            ],
            'laporan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Laporan tidak boleh kosong'
                ]
            ]
        ])) {
            return redirect()->to(site_url('lhkpn/detail/' . $this->request->getPost('id_lhkpn')))->withInput();
        } else {
            $data = [
                'id_lhkpn' => $this->request->getPost('id_lhkpn'),
                'nama' => $this->request->getPost('nama'),
                'jabatan' => $this->request->getPost('jabatan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelLhkpnDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil ditambah');
            return redirect()->to(site_url('lhkpn/detail/' . $this->request->getPost('id_lhkpn')));
        }
    }


    public function ubah()
    {
        if (!$this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama tidak boleh kosong'
                ]
            ],
            'jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jabatan tidak boleh kosong'
                ]
            ],
            'laporan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Laporan tidak boleh kosong'
                ]
            ]
        ])) {
            return redirect()->to(site_url('lhkpn/detail/' . $this->request->getPost('id_lhkpn')))->withInput();
        } else {
            $data = [
                'id' => $this->request->getPost('id'),
                'id_lhkpn' => $this->request->getPost('id_lhkpn'),
                'nama' => $this->request->getPost('nama'),
                'jabatan' => $this->request->getPost('jabatan'),
                'laporan' => $this->request->getPost('laporan')
            ];
            $this->modelLhkpnDetail->save($data);
            session()->setFlashdata('pesan', 'Data berhasil diubah');
            return redirect()->to(site_url('lhkpn/detail/' . $this->request->getPost('id_lhkpn')));
        }
    }

    public function hapus($id)
    {
        $this->modelLhkpnDetail->delete($id);
        return redirect()->to(site_url('lhkpn'));
    }
}
