<?php

namespace App\Controllers;

use App\Models\PangkatGolModel;
use CodeIgniter\HTTP\RedirectResponse;

class PangkatGol extends BaseController
{
    private PangkatGolModel $pangkatModel;

    public function __construct()
    {
        $this->pangkatModel = new PangkatGolModel();
    }

    public function index(): string
    {
        return view('administrator/database/pangkatgol/data', [
            'title'      => 'Data Pangkat & Golongan - SIPETA',
            'parent'     => 'Administrasi',
            'child'      => 'Pangkat / Golongan',
            'pangkatgol' => $this->pangkatModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function save(): RedirectResponse
    {
        $rules = [
            'nama' => ['label' => 'Pangkat / Golongan', 'rules' => ['required', 'string', 'max_length[255]', 'is_unique[pangkat_gol.nama]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('pangkatgol'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->pangkatModel->insert([
            'nama' => trim((string) $this->request->getPost('nama')),
        ]);

        return redirect()->to(base_url('pangkatgol'))->with('success', 'Data pangkat dan golongan berhasil ditambahkan.');
    }

    public function update(): RedirectResponse
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->pangkatModel->find($id) === null) {
            return redirect()->to(base_url('pangkatgol'))->with('error', 'Data pangkat dan golongan tidak ditemukan.');
        }

        $rules = [
            'nama' => ['label' => 'Pangkat / Golongan', 'rules' => ['required', 'string', 'max_length[255]', "is_unique[pangkat_gol.nama,id,{$id}]"]],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('pangkatgol'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->pangkatModel->update($id, [
            'nama' => trim((string) $this->request->getPost('nama')),
        ]);

        return redirect()->to(base_url('pangkatgol'))->with('success', 'Data pangkat dan golongan berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        if ($this->pangkatModel->find($id) === null) {
            return redirect()->to(base_url('pangkatgol'))->with('error', 'Data pangkat dan golongan tidak ditemukan.');
        }

        if ($this->pangkatModel->isInUse($id)) {
            return redirect()->to(base_url('pangkatgol'))
                ->with('error', 'Pangkat / Golongan tidak dapat dihapus karena masih digunakan oleh akun pengguna.');
        }

        $this->pangkatModel->delete($id);

        return redirect()->to(base_url('pangkatgol'))->with('success', 'Data pangkat dan golongan berhasil dihapus.');
    }
}
