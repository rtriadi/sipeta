<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\InformasiPublikDetailModel;
use App\Models\InformasiPublikModel;
use CodeIgniter\HTTP\RedirectResponse;

class InformasiPublik extends BaseYearlyParentController
{
    private InformasiPublikModel $model;
    private InformasiPublikDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new InformasiPublikModel();
        $this->detailModel = new InformasiPublikDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'informasi_publik'; }
    protected function parentTitle(): string { return 'Informasi Publik'; }
    protected function parentGroup(): string { return 'Perkara & Layanan Publik'; }
    protected function parentRoute(): string { return 'informasipublik'; }
    protected function parentDescription(): string { return 'Kelola laporan bulanan pelayanan informasi publik (PPID).'; }

    /**
     * Fixes the 10-months-per-year Undefined Offset crash ($bulan[date('m') - 1]).
     */
    protected function statusAlertText(int $tahun): ?array
    {
        $bulan  = sipeta_month_name((int) date('n'));
        $exists = $this->model->hasMonthDetailForYear($tahun, $bulan);

        return [
            'ok'      => $exists,
            'message' => $exists
                ? "Laporan Informasi Publik bulan {$bulan} {$tahun} sudah diunggah."
                : "Laporan Informasi Publik bulan {$bulan} {$tahun} belum diunggah.",
        ];
    }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('informasipublik'))->with('error', 'Data Informasi Publik tidak ditemukan.');
        }

        return view('administrator/crud/v_month_link_detail', [
            'title'     => 'Detail Informasi Publik Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Perkara & Layanan Publik',
            'child'     => 'Detail Informasi Publik Tahun ' . $parent['tahun'],
            'route'     => 'informasipublik',
            'label'     => 'Informasi Publik',
            'parentRow' => $parent,
            'fkField'   => 'id_informasi_publik',
            'details'   => $this->detailModel->findByParent($id),
            'months'    => sipeta_months(),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_informasi_publik');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('informasipublik'))->with('error', 'Periode Informasi Publik tidak ditemukan.');
        }

        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsMonth($parentId, $bulan)) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('error', "Laporan bulan {$bulan} sudah ada untuk tahun ini.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_informasi_publik' => $parentId, 'bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('informasipublik/detail/' . $parentId))->with('success', 'Dokumen Informasi Publik berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('informasipublik'))->with('error', 'Detail Informasi Publik tidak ditemukan.');
        }

        $parentId  = (int) $existing['id_informasi_publik'];
        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsMonth($parentId, $bulan, $id)) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('error', "Laporan bulan {$bulan} sudah ada untuk tahun ini.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('informasipublik/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('informasipublik/detail/' . $parentId))->with('success', 'Dokumen Informasi Publik berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('informasipublik'))->with('error', 'Detail Informasi Publik tidak ditemukan.');
        }

        $parentId = (int) $existing['id_informasi_publik'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('informasipublik/detail/' . $parentId))->with('success', 'Dokumen Informasi Publik berhasil dihapus.');
    }
}
