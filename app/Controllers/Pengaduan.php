<?php

namespace App\Controllers;

use App\Models\PengaduanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pengaduan extends BaseAdminCrudController
{
    private PengaduanModel $model;

    public function __construct()
    {
        $this->model = new PengaduanModel();
    }

    public function index(): string
    {
        $tahun = (int) date('Y');
        $bulan = sipeta_month_name((int) date('n'));

        return view('administrator/laporan/laporan_pelayanan_pengaduan/v_pengaduan', [
            'title'       => 'Pelayanan Pengaduan - SIPETA',
            'parent'      => 'Perkara & Layanan Publik',
            'child'       => 'Pelayanan Pengaduan',
            'bulanNow'    => $bulan,
            'tahunNow'    => $tahun,
            'statusBulan' => $this->model->existsByPeriod('bulan', $bulan, (string) $tahun),
            'months'      => sipeta_months(),
        ]);
    }

    public function show(): ResponseInterface
    {
        return $this->jsonTablePage($this->model->fetchTablePage($this->request));
    }

    public function store(): ResponseInterface
    {
        $rules = $this->validationRules();
        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $bulan = (string) $this->request->getPost('bulan');
        $tahun = (string) ((int) $this->request->getPost('tahun'));

        if ($this->model->existsByPeriod('bulan', $bulan, $tahun)) {
            return $this->jsonFail("Data pengaduan bulan {$bulan} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $id = (int) $this->model->insert([
            'bulan'                => $bulan,
            'tahun'                => $tahun,
            'jumlah_pengaduan'     => (int) $this->request->getPost('jumlah_pengaduan'),
            'jumlah_tindak_lanjut' => (int) $this->request->getPost('jumlah_tindak_lanjut'),
            'hakim'                => (int) $this->request->getPost('hakim'),
            'non_hakim'            => (int) $this->request->getPost('non_hakim'),
            'ket'                  => trim((string) ($this->request->getPost('ket') ?? '')),
        ], true);

        return $this->jsonOk('Data Pelayanan Pengaduan berhasil disimpan.', ['id' => $id], 201);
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

        if (! $this->validate($this->validationRules())) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $bulan = (string) $this->request->getPost('bulan');
        $tahun = (string) ((int) $this->request->getPost('tahun'));

        if ($this->model->existsByPeriod('bulan', $bulan, $tahun, $id)) {
            return $this->jsonFail("Data pengaduan bulan {$bulan} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $this->model->update($id, [
            'bulan'                => $bulan,
            'tahun'                => $tahun,
            'jumlah_pengaduan'     => (int) $this->request->getPost('jumlah_pengaduan'),
            'jumlah_tindak_lanjut' => (int) $this->request->getPost('jumlah_tindak_lanjut'),
            'hakim'                => (int) $this->request->getPost('hakim'),
            'non_hakim'            => (int) $this->request->getPost('non_hakim'),
            'ket'                  => trim((string) ($this->request->getPost('ket') ?? '')),
        ]);

        return $this->jsonOk('Data Pelayanan Pengaduan berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->model->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $this->model->delete($id);

        return $this->jsonOk('Data Pelayanan Pengaduan berhasil dihapus.');
    }

    /** @return array<string, array<string, mixed>> */
    private function validationRules(): array
    {
        $monthsCsv = implode(',', sipeta_months());

        return [
            'bulan'                => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'tahun'                => ['label' => 'Tahun', 'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]']],
            'jumlah_pengaduan'     => ['label' => 'Jumlah Pengaduan', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]']],
            'jumlah_tindak_lanjut' => ['label' => 'Jumlah Tindak Lanjut', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]']],
            'hakim'                => ['label' => 'Terlapor Hakim', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]']],
            'non_hakim'            => ['label' => 'Terlapor Non-Hakim', 'rules' => ['required', 'integer', 'greater_than_equal_to[0]']],
            'ket'                  => ['label' => 'Keterangan', 'rules' => ['permit_empty', 'string', 'max_length[1000]']],
        ];
    }
}
