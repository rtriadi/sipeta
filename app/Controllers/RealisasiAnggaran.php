<?php

namespace App\Controllers;

use App\Models\RealisasiAnggaranDetailModel;
use App\Models\RealisasiAnggaranModel;
use App\Services\ExcelImportService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class RealisasiAnggaran extends BaseAdminCrudController
{
    private RealisasiAnggaranModel $model;
    private RealisasiAnggaranDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new RealisasiAnggaranModel();
        $this->detailModel = new RealisasiAnggaranDetailModel();
    }

    public function index(): string
    {
        $tahun = (int) date('Y');
        $bulan = sipeta_month_name((int) date('n'));

        return view('administrator/laporan/laporan_realisasi_anggaran/v_realisasi_anggaran', [
            'title'       => 'Realisasi Anggaran - SIPETA',
            'parent'      => 'Keuangan & Anggaran',
            'child'       => 'Realisasi Anggaran',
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
        if (! $this->validate($this->rules())) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $bulan = (string) $this->request->getPost('bulan');
        $tahun = (string) ((int) $this->request->getPost('tahun'));

        if ($this->model->existsByPeriod('bulan', $bulan, $tahun)) {
            return $this->jsonFail("Realisasi Anggaran bulan {$bulan} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $id = (int) $this->model->insert([
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'satuan_kerja'    => trim((string) $this->request->getPost('satuan_kerja')),
            'k_l'             => trim((string) $this->request->getPost('k_l')),
            'unit_organisasi' => trim((string) $this->request->getPost('unit_organisasi')),
        ], true);

        return $this->jsonOk('Periode Realisasi Anggaran berhasil ditambahkan.', ['id' => $id], 201);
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

        if (! $this->validate($this->rules())) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $bulan = (string) $this->request->getPost('bulan');
        $tahun = (string) ((int) $this->request->getPost('tahun'));

        if ($this->model->existsByPeriod('bulan', $bulan, $tahun, $id)) {
            return $this->jsonFail("Realisasi Anggaran bulan {$bulan} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $this->model->update($id, [
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'satuan_kerja'    => trim((string) $this->request->getPost('satuan_kerja')),
            'k_l'             => trim((string) $this->request->getPost('k_l')),
            'unit_organisasi' => trim((string) $this->request->getPost('unit_organisasi')),
        ]);

        return $this->jsonOk('Data Realisasi Anggaran berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->model->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        if (! $this->model->deleteWithDetails($id)) {
            return $this->jsonFail('Gagal menghapus data beserta detailnya.', [], 500);
        }

        return $this->jsonOk('Data Realisasi Anggaran beserta detailnya berhasil dihapus.');
    }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('realisasianggaran'))->with('error', 'Data Realisasi Anggaran tidak ditemukan.');
        }

        $details = $this->detailModel->findByParent($id);

        return view('administrator/laporan/laporan_realisasi_anggaran/v_realisasi_anggaran_detail', [
            'title'     => "Detail Realisasi Anggaran {$parent['bulan']} {$parent['tahun']} - SIPETA",
            'parent'    => 'Keuangan & Anggaran',
            'child'     => "Detail Realisasi Anggaran ({$parent['bulan']} {$parent['tahun']})",
            'parentRow' => $parent,
            'details'   => $details,
            'summary'   => RealisasiAnggaranModel::computeSummary($details),
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('realisasianggaran'))->with('error', 'Baris detail tidak ditemukan.');
        }

        $parentId = (int) $existing['id_realisasi_anggaran'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('realisasianggaran/detail/' . $parentId))->with('success', 'Baris detail Realisasi Anggaran berhasil dihapus.');
    }

    public function importExcel(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_realisasi_anggaran');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('realisasianggaran'))->with('error', 'Periode Realisasi Anggaran tidak ditemukan.');
        }

        $validation = service('validation');
        if (! $validation->run([], 'fileexcel')) {
            return redirect()->to(base_url('realisasianggaran/detail/' . $parentId))
                ->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('fileexcel');
        if ($file === null) {
            return redirect()->to(base_url('realisasianggaran/detail/' . $parentId))->with('error', 'File Excel tidak ditemukan.');
        }

        try {
            $result = (new ExcelImportService())->importRealisasiAnggaran($file, $parentId, true);

            return redirect()->to(base_url('realisasianggaran/detail/' . $parentId))
                ->with('success', "Berhasil mengimpor {$result['inserted']} baris detail Realisasi Anggaran.");
        } catch (Throwable $e) {
            log_message('error', 'RealisasiAnggaran import failed: ' . $e->getMessage());

            return redirect()->to(base_url('realisasianggaran/detail/' . $parentId))
                ->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function rules(): array
    {
        $monthsCsv = implode(',', sipeta_months());

        return [
            'bulan'           => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'tahun'           => ['label' => 'Tahun', 'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]']],
            'satuan_kerja'    => ['label' => 'Satuan Kerja', 'rules' => ['required', 'string', 'max_length[255]']],
            'k_l'             => ['label' => 'Kementerian / Lembaga', 'rules' => ['required', 'string', 'max_length[255]']],
            'unit_organisasi' => ['label' => 'Unit Organisasi', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
    }
}
