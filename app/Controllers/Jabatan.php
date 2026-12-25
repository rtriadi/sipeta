<?php

namespace App\Controllers;

use App\Models\JabatanModel;
use CodeIgniter\HTTP\RedirectResponse;

class Jabatan extends BaseController
{
    private JabatanModel $jabatanModel;

    public function __construct()
    {
        $this->jabatanModel = new JabatanModel();
    }

    public function index(): string
    {
        return view('administrator/database/jabatan/data', [
            'title'   => 'Data Jabatan - SIPETA',
            'parent'  => 'Administrasi',
            'child'   => 'Jabatan',
            'jabatan' => $this->jabatanModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function save(): RedirectResponse
    {
        $rules = [
            'nama'  => ['label' => 'Nama Jabatan', 'rules' => ['required', 'string', 'max_length[255]', 'is_unique[jabatan.nama]']],
            'level' => ['label' => 'Level Jabatan', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]', 'less_than_equal_to[9]']],
            'kode'  => ['label' => 'Atasan Langsung', 'rules' => ['permit_empty', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('jabatan'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->jabatanModel->insert([
            'nama'  => trim((string) $this->request->getPost('nama')),
            'level' => (int) $this->request->getPost('level'),
            'kode'  => trim((string) ($this->request->getPost('kode') ?? '')),
        ]);

        return redirect()->to(base_url('jabatan'))->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    public function update(): RedirectResponse
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->jabatanModel->find($id) === null) {
            return redirect()->to(base_url('jabatan'))->with('error', 'Data jabatan tidak ditemukan.');
        }

        $rules = [
            'nama'  => ['label' => 'Nama Jabatan', 'rules' => ['required', 'string', 'max_length[255]', "is_unique[jabatan.nama,id,{$id}]"]],
            'level' => ['label' => 'Level Jabatan', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]', 'less_than_equal_to[9]']],
            'kode'  => ['label' => 'Atasan Langsung', 'rules' => ['permit_empty', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('jabatan'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->jabatanModel->update($id, [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'level' => (int) $this->request->getPost('level'),
            'kode'  => trim((string) ($this->request->getPost('kode') ?? '')),
        ]);

        return redirect()->to(base_url('jabatan'))->with('success', 'Data jabatan berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        if ($this->jabatanModel->find($id) === null) {
            return redirect()->to(base_url('jabatan'))->with('error', 'Data jabatan tidak ditemukan.');
        }

        if ($this->jabatanModel->isInUse($id)) {
            return redirect()->to(base_url('jabatan'))
                ->with('error', 'Jabatan tidak dapat dihapus karena masih digunakan oleh akun pengguna aktif.');
        }

        $this->jabatanModel->delete($id);

        return redirect()->to(base_url('jabatan'))->with('success', 'Data jabatan berhasil dihapus.');
    }
}
