<?php

namespace App\Controllers;

use App\Models\PangkatGolModel;

class PangkatGol extends BaseController
{
    public function __construct()
    {
        $this->pangkatgolModel = new PangkatGolModel();
    }

    public function index()
    {
        $data = [
            'parent' => 'Database',
            'child' => 'Pangkat/Gol',
            'pangkatgol' => $this->pangkatgolModel->get(),
            'validation' => \Config\Services::validation(),
            'js' => ''
        ];
        return view('administrator/database/pangkatgol/data', $data);
    }

    public function save()
    {
        if (!$this->validate([
            'nama' => [
                'rules' => 'required|is_unique[pangkat_gol.nama]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ])) {
            return redirect()->to(site_url('pangkatgol'))->withInput();
        }

        $this->pangkatgolModel->save([
            'nama' => $this->request->getVar('nama')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan');
        return redirect()->to(site_url('pangkatgol'));
    }

    public function update()
    {
        $id = $this->request->getVar('id');
        if (!$this->validate([
            'nama' => [
                'rules' => "required|is_unique[pangkat_gol.nama,id,$id]",
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ])) {
            return redirect()->to(site_url('pangkatgol'))->withInput();
        }

        $this->pangkatgolModel->save([
            'id' => $id,
            'nama' => $this->request->getVar('nama')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(site_url('pangkatgol'));
    }

    public function delete($id)
    {
        $this->pangkatgolModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(site_url('pangkatgol'));
    }
}
