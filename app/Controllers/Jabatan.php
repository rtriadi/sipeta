<?php

namespace App\Controllers;

use App\Models\JabatanModel;

class Jabatan extends BaseController
{
    public function __construct()
    {
        $this->jabatanModel = new JabatanModel();
    }

    public function index()
    {
        $data = [
            'parent' => 'Database',
            'child' => 'Jabatan',
            'jabatan' => $this->jabatanModel->get(),
            'validation' => \Config\Services::validation(),
            'js' => ''
        ];
        return view('administrator/database/jabatan/data', $data);
    }

    public function save()
    {
        if (!$this->validate([
            'nama' => [
                'rules' => 'required|is_unique[jabatan.nama]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'level' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ]
        ])) {
            return redirect()->to(site_url('jabatan'))->withInput();
        }

        $this->jabatanModel->save([
            'nama' => $this->request->getPost('nama'),
            'level' => $this->request->getPost('level'),
            'kode' => $this->request->getPost('kode')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan');
        return redirect()->to(site_url('jabatan'));
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        if (!$this->validate([
            'nama' => [
                'rules' => "required|is_unique[jabatan.nama,id,$id]",
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'level' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ]
        ])) {
            return redirect()->to(site_url('jabatan'))->withInput();
        }

        $this->jabatanModel->save([
            'id' => $id,
            'nama' => $this->request->getPost('nama'),
            'level' => $this->request->getPost('level'),
            'kode' => $this->request->getPost('kode')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(site_url('jabatan'));
    }

    public function delete($id)
    {
        $this->jabatanModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(site_url('jabatan'));
    }
}
