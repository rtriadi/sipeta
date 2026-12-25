<?php

namespace App\Controllers;

use App\Models\RatingModel;
use CodeIgniter\HTTP\RedirectResponse;

class Rating extends BaseController
{
    private RatingModel $ratingModel;

    public function __construct()
    {
        $this->ratingModel = new RatingModel();
    }

    public function index(): string
    {
        return view('administrator/rating/v_rating', [
            'title'   => 'Penilaian Pengguna - SIPETA',
            'parent'  => 'Administrasi',
            'child'   => 'Rating Aplikasi',
            'rating'  => $this->ratingModel->orderBy('id', 'DESC')->findAll(),
            'summary' => $this->ratingModel->getSummary(false),
        ]);
    }

    public function update(): RedirectResponse
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->ratingModel->find($id) === null) {
            return redirect()->to(base_url('rating'))->with('error', 'Data rating tidak ditemukan.');
        }

        $rules = [
            'ip'         => ['label' => 'IP Address', 'rules' => ['required', 'string', 'max_length[45]', "is_unique[rating.ip,id,{$id}]"]],
            'nama'       => ['label' => 'Nama', 'rules' => ['required', 'string', 'max_length[120]']],
            'rating'     => ['label' => 'Nilai Rating', 'rules' => ['required', 'in_list[1,2,3,4,5]']],
            'keterangan' => ['label' => 'Saran / Masukan', 'rules' => ['permit_empty', 'string', 'max_length[1000]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('rating'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->ratingModel->update($id, [
            'ip'         => trim((string) $this->request->getPost('ip')),
            'nama'       => trim((string) $this->request->getPost('nama')),
            'rating'     => (string) $this->request->getPost('rating'),
            'keterangan' => trim((string) ($this->request->getPost('keterangan') ?? '')),
        ]);
        $this->ratingModel->invalidateCache();

        return redirect()->to(base_url('rating'))->with('success', 'Data penilaian berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        if ($this->ratingModel->find($id) === null) {
            return redirect()->to(base_url('rating'))->with('error', 'Data rating tidak ditemukan.');
        }

        $this->ratingModel->delete($id);
        $this->ratingModel->invalidateCache();

        return redirect()->to(base_url('rating'))->with('success', 'Data penilaian berhasil dihapus.');
    }
}
