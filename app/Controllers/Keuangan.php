<?php

namespace App\Controllers;

use App\Models\KeuanganModel;
use CodeIgniter\HTTP\ResponseInterface;

class Keuangan extends BaseAdminCrudController
{
    private KeuanganModel $model;

    public function __construct()
    {
        $this->model = new KeuanganModel();
    }

    public function index(): string
    {
        $tahun    = (int) date('Y');
        $semester = (int) date('n') <= 6 ? 'Semester I' : 'Semester II';

        return view('administrator/laporan_keuangan/v_keuangan', [
            'title'          => 'Laporan Keuangan - SIPETA',
            'parent'         => 'Keuangan & Anggaran',
            'child'          => 'Laporan Keuangan',
            'semesterNow'    => $semester,
            'tahunNow'       => $tahun,
            'statusSemester' => $this->model->existsByPeriod('semester', $semester, $tahun),
        ]);
    }

    public function show(): ResponseInterface
    {
        return $this->jsonTablePage($this->model->fetchTablePage($this->request));
    }

    public function store(): ResponseInterface
    {
        $rules = [
            'semester' => ['label' => 'Semester', 'rules' => ['required', 'in_list[Semester I,Semester II]']],
            'tahun'    => ['label' => 'Tahun', 'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]']],
            'laporan'  => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $semester = (string) $this->request->getPost('semester');
        $tahun    = (int) $this->request->getPost('tahun');

        if ($this->model->existsByPeriod('semester', $semester, $tahun)) {
            return $this->jsonFail("Laporan Keuangan {$semester} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return $this->jsonFail('Tautan dokumen tidak valid.', ['laporan' => 'Tautan harus berupa URL http:// atau https:// yang valid.'], 422);
        }

        $id = (int) $this->model->insert([
            'semester' => $semester,
            'tahun'    => $tahun,
            'laporan'  => $safeUrl,
        ], true);

        return $this->jsonOk('Data Laporan Keuangan berhasil disimpan.', ['id' => $id], 201);
    }

    public function edit(): ResponseInterface
    {
        $id  = (int) ($this->request->getPost('id') ?? $this->request->getGet('id') ?? 0);
        $row = $id > 0 ? $this->model->find($id) : null;
        if ($row === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        return $this->jsonOk('Data ditemukan.', $row);
    }

    public function update(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->model->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $rules = [
            'semester' => ['label' => 'Semester', 'rules' => ['required', 'in_list[Semester I,Semester II]']],
            'tahun'    => ['label' => 'Tahun', 'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]']],
            'laporan'  => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $semester = (string) $this->request->getPost('semester');
        $tahun    = (int) $this->request->getPost('tahun');

        if ($this->model->existsByPeriod('semester', $semester, $tahun, $id)) {
            return $this->jsonFail("Laporan Keuangan {$semester} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return $this->jsonFail('Tautan dokumen tidak valid.', ['laporan' => 'Tautan harus berupa URL http:// atau https:// yang valid.'], 422);
        }

        $this->model->update($id, [
            'semester' => $semester,
            'tahun'    => $tahun,
            'laporan'  => $safeUrl,
        ]);

        return $this->jsonOk('Data Laporan Keuangan berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->model->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $this->model->delete($id);

        return $this->jsonOk('Data Laporan Keuangan berhasil dihapus.');
    }
}
