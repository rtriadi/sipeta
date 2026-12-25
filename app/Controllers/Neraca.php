<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\NeracaDetailModel;
use App\Models\NeracaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Neraca extends BaseYearlyParentController
{
    private NeracaModel $model;
    private NeracaDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new NeracaModel();
        $this->detailModel = new NeracaDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'neraca'; }
    protected function parentTitle(): string { return 'Neraca Keuangan'; }
    protected function parentGroup(): string { return 'Keuangan & Anggaran'; }
    protected function parentRoute(): string { return 'neraca'; }
    protected function parentDescription(): string { return 'Kelola laporan Neraca DIPA 01 & DIPA 04 per bulan dan tahun.'; }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('neraca'))->with('error', 'Data Neraca tidak ditemukan.');
        }

        return view('administrator/laporan/neraca/v_neraca_detail', [
            'title'     => 'Detail Neraca Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Keuangan & Anggaran',
            'child'     => 'Detail Neraca Tahun ' . $parent['tahun'],
            'parentRow' => $parent,
            'details'   => $this->detailModel->findByParent($id),
            'months'    => sipeta_months(),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_neraca');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('neraca'))->with('error', 'Periode Neraca tidak ditemukan.');
        }

        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa  = (string) $this->request->getPost('dipa');
        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsDipaMonth($parentId, $dipa, $bulan)) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('error', "Neraca DIPA {$dipa} bulan {$bulan} sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_neraca' => $parentId, 'dipa' => $dipa, 'bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('neraca/detail/' . $parentId))->with('success', 'Dokumen Neraca berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('neraca'))->with('error', 'Detail Neraca tidak ditemukan.');
        }

        $parentId  = (int) $existing['id_neraca'];
        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa  = (string) $this->request->getPost('dipa');
        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsDipaMonth($parentId, $dipa, $bulan, $id)) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('error', "Neraca DIPA {$dipa} bulan {$bulan} sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('neraca/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['dipa' => $dipa, 'bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('neraca/detail/' . $parentId))->with('success', 'Dokumen Neraca berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('neraca'))->with('error', 'Detail Neraca tidak ditemukan.');
        }

        $parentId = (int) $existing['id_neraca'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('neraca/detail/' . $parentId))->with('success', 'Dokumen Neraca berhasil dihapus.');
    }
}
