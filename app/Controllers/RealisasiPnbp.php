<?php

namespace App\Controllers;

use App\Models\RealisasiPnbpDetailModel;
use App\Models\RealisasiPnbpModel;
use App\Services\ExcelImportService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class RealisasiPnbp extends BaseAdminCrudController
{
    private RealisasiPnbpModel $model;
    private RealisasiPnbpDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new RealisasiPnbpModel();
        $this->detailModel = new RealisasiPnbpDetailModel();
    }

    public function index(): string
    {
        $tahun    = (int) date('Y');
        $semester = (int) date('n') <= 6 ? 'Semester I' : 'Semester II';

        return view('administrator/laporan/realisasi_pnbp/v_realisasi_pnbp', [
            'title'          => 'Realisasi PNBP - SIPETA',
            'parent'         => 'Keuangan & Anggaran',
            'child'          => 'Realisasi PNBP',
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
        if (! $this->validate($this->rules())) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $semester = (string) $this->request->getPost('semester');
        $tahun    = (int) $this->request->getPost('tahun');

        if ($this->model->existsByPeriod('semester', $semester, $tahun)) {
            return $this->jsonFail("Realisasi PNBP {$semester} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $id = (int) $this->model->insert([
            'semester' => $semester,
            'tahun'    => $tahun,
        ], true);

        return $this->jsonOk('Periode Realisasi PNBP berhasil ditambahkan.', ['id' => $id], 201);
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

        $semester = (string) $this->request->getPost('semester');
        $tahun    = (int) $this->request->getPost('tahun');

        if ($this->model->existsByPeriod('semester', $semester, $tahun, $id)) {
            return $this->jsonFail("Realisasi PNBP {$semester} tahun {$tahun} sudah tersedia.", [], 409);
        }

        $this->model->update($id, [
            'semester' => $semester,
            'tahun'    => $tahun,
        ]);

        return $this->jsonOk('Periode Realisasi PNBP berhasil diperbarui.');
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

        return $this->jsonOk('Data Realisasi PNBP beserta detailnya berhasil dihapus.');
    }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('realisasipnbp'))->with('error', 'Data Realisasi PNBP tidak ditemukan.');
        }

        $details = $this->detailModel->findByParent($id);

        return view('administrator/laporan/realisasi_pnbp/v_realisasi_pnbp_detail', [
            'title'     => "Detail Realisasi PNBP {$parent['semester']} {$parent['tahun']} - SIPETA",
            'parent'    => 'Keuangan & Anggaran',
            'child'     => "Detail Realisasi PNBP ({$parent['semester']} {$parent['tahun']})",
            'parentRow' => $parent,
            'details'   => $details,
            'summary'   => RealisasiPnbpModel::computeSummary($details),
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('realisasipnbp'))->with('error', 'Baris detail tidak ditemukan.');
        }

        $parentId = (int) $existing['id_realisasi_pnbp'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('realisasipnbp/detail/' . $parentId))->with('success', 'Baris detail Realisasi PNBP berhasil dihapus.');
    }

    public function importExcel(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_realisasi_pnbp');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('realisasipnbp'))->with('error', 'Periode Realisasi PNBP tidak ditemukan.');
        }

        $validation = service('validation');
        if (! $validation->run([], 'fileexcel')) {
            return redirect()->to(base_url('realisasipnbp/detail/' . $parentId))
                ->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('fileexcel');
        if ($file === null) {
            return redirect()->to(base_url('realisasipnbp/detail/' . $parentId))->with('error', 'File Excel tidak ditemukan.');
        }

        try {
            $result = (new ExcelImportService())->importRealisasiPnbp($file, $parentId, true);

            return redirect()->to(base_url('realisasipnbp/detail/' . $parentId))
                ->with('success', "Berhasil mengimpor {$result['inserted']} baris detail Realisasi PNBP.");
        } catch (Throwable $e) {
            log_message('error', 'RealisasiPnbp import failed: ' . $e->getMessage());

            return redirect()->to(base_url('realisasipnbp/detail/' . $parentId))
                ->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function rules(): array
    {
        return [
            'semester' => ['label' => 'Semester', 'rules' => ['required', 'in_list[Semester I,Semester II]']],
            'tahun'    => ['label' => 'Tahun', 'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]']],
        ];
    }
}
