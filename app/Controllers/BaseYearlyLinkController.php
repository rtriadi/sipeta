<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Shared hardened CRUD controller for yearly single-link reports
 * (AsetInventaris, Lhkasn, Lkjip, Tahunan). Eliminates Validation Rule Injection and copy-paste bugs.
 */
abstract class BaseYearlyLinkController extends BaseAdminCrudController
{
    abstract protected function reportModel(): BaseDataTableModel;

    abstract protected function reportTable(): string;

    abstract protected function reportTitle(): string;

    abstract protected function reportParent(): string;

    abstract protected function reportRoute(): string;

    abstract protected function reportDescription(): string;

    public function index(): string
    {
        $tahun = (int) date('Y');
        $exists = $this->reportModel()->existsByYear($tahun);

        return view('administrator/crud/v_yearly_link', [
            'title'       => $this->reportTitle() . ' - SIPETA',
            'parent'      => $this->reportParent(),
            'child'       => $this->reportTitle(),
            'description' => $this->reportDescription(),
            'route'       => $this->reportRoute(),
            'statusTahun' => $exists,
            'tahunNow'    => $tahun,
        ]);
    }

    public function show(): ResponseInterface
    {
        return $this->jsonTablePage($this->reportModel()->fetchTablePage($this->request));
    }

    public function store(): ResponseInterface
    {
        $table = $this->reportTable();
        $rules = [
            'tahun'   => [
                'label'  => 'Tahun',
                'rules'  => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]', "is_unique[{$table}.tahun]"],
                'errors' => ['is_unique' => 'Data untuk tahun tersebut sudah ada.'],
            ],
            'nama'    => ['label' => 'Nama Laporan', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return $this->jsonFail('Tautan dokumen tidak valid.', ['laporan' => 'Tautan harus berupa URL http:// atau https:// yang valid.'], 422);
        }

        $id = (int) $this->reportModel()->insert([
            'tahun'   => (int) $this->request->getPost('tahun'),
            'nama'    => trim((string) $this->request->getPost('nama')),
            'laporan' => $safeUrl,
        ], true);

        return $this->jsonOk('Data berhasil disimpan.', ['id' => $id], 201);
    }

    public function edit(): ResponseInterface
    {
        $id  = (int) ($this->request->getPost('id') ?? $this->request->getGet('id') ?? 0);
        $row = $id > 0 ? $this->reportModel()->find($id) : null;
        if ($row === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        return $this->jsonOk('Data ditemukan.', $row);
    }

    public function update(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->reportModel()->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $table = $this->reportTable();
        $rules = [
            'tahun'   => [
                'label'  => 'Tahun',
                'rules'  => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]', "is_unique[{$table}.tahun,id,{$id}]"],
                'errors' => ['is_unique' => 'Data untuk tahun tersebut sudah ada.'],
            ],
            'nama'    => ['label' => 'Nama Laporan', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali isian formulir Anda.', $this->validator->getErrors(), 422);
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return $this->jsonFail('Tautan dokumen tidak valid.', ['laporan' => 'Tautan harus berupa URL http:// atau https:// yang valid.'], 422);
        }

        $this->reportModel()->update($id, [
            'tahun'   => (int) $this->request->getPost('tahun'),
            'nama'    => trim((string) $this->request->getPost('nama')),
            'laporan' => $safeUrl,
        ]);

        return $this->jsonOk('Data berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->reportModel()->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $this->reportModel()->delete($id);

        return $this->jsonOk('Data berhasil dihapus.');
    }
}
