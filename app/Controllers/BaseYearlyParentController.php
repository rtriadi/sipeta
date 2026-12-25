<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Shared parent-year CRUD for reports that own child detail tables
 * (Dipa, Rkakl, Calk, Neraca, Lhkpn, BiayaPerkara, InformasiPublik).
 * Fixes broken update() no-ops, Calk double-subtraction, Dipa/Lhkpn +1 hack, and orphaned child rows.
 */
abstract class BaseYearlyParentController extends BaseAdminCrudController
{
    abstract protected function parentModel(): BaseDataTableModel;

    abstract protected function deleteParentWithChildren(int $id): bool;

    abstract protected function parentTable(): string;

    abstract protected function parentTitle(): string;

    abstract protected function parentGroup(): string;

    abstract protected function parentRoute(): string;

    abstract protected function parentDescription(): string;

    protected function statusAlertText(int $tahun): ?array
    {
        $exists = $this->parentModel()->existsByYear($tahun);

        return [
            'ok'      => $exists,
            'message' => $exists
                ? "Periode {$this->parentTitle()} tahun {$tahun} sudah tersedia."
                : "Periode {$this->parentTitle()} tahun {$tahun} belum dibuat.",
        ];
    }

    public function index(): string
    {
        $tahun = (int) date('Y');

        return view('administrator/crud/v_yearly_parent', [
            'title'       => $this->parentTitle() . ' - SIPETA',
            'parent'      => $this->parentGroup(),
            'child'       => $this->parentTitle(),
            'description' => $this->parentDescription(),
            'route'       => $this->parentRoute(),
            'statusAlert' => $this->statusAlertText($tahun),
            'tahunNow'    => $tahun,
        ]);
    }

    public function show(): ResponseInterface
    {
        return $this->jsonTablePage($this->parentModel()->fetchTablePage($this->request));
    }

    public function store(): ResponseInterface
    {
        $table = $this->parentTable();
        $rules = [
            'tahun' => [
                'label'  => 'Tahun',
                'rules'  => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]', "is_unique[{$table}.tahun]"],
                'errors' => ['is_unique' => 'Data untuk tahun tersebut sudah ada.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali tahun yang dimasukkan.', $this->validator->getErrors(), 422);
        }

        $id = (int) $this->parentModel()->insert([
            'tahun' => (int) $this->request->getPost('tahun'),
        ], true);

        return $this->jsonOk('Periode tahun berhasil ditambahkan.', ['id' => $id], 201);
    }

    public function edit(): ResponseInterface
    {
        $id  = (int) ($this->request->getPost('id') ?? $this->request->getGet('id') ?? 0);
        $row = $id > 0 ? $this->parentModel()->find($id) : null;
        if ($row === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        return $this->jsonOk('Data ditemukan.', $row);
    }

    public function update(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->parentModel()->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        $table = $this->parentTable();
        $rules = [
            'tahun' => [
                'label'  => 'Tahun',
                'rules'  => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]', "is_unique[{$table}.tahun,id,{$id}]"],
                'errors' => ['is_unique' => 'Data untuk tahun tersebut sudah ada.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali tahun yang dimasukkan.', $this->validator->getErrors(), 422);
        }

        $this->parentModel()->update($id, [
            'tahun' => (int) $this->request->getPost('tahun'),
        ]);

        return $this->jsonOk('Periode tahun berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->parentModel()->find($id) === null) {
            return $this->jsonFail('Data tidak ditemukan.', [], 404);
        }

        if (! $this->deleteParentWithChildren($id)) {
            return $this->jsonFail('Gagal menghapus data beserta detailnya.', [], 500);
        }

        return $this->jsonOk('Data dan seluruh detail terkait berhasil dihapus.');
    }
}
