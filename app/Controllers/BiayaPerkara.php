<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\BiayaPerkaraDetailModel;
use App\Models\BiayaPerkaraModel;
use CodeIgniter\HTTP\RedirectResponse;

class BiayaPerkara extends BaseYearlyParentController
{
    private BiayaPerkaraModel $model;
    private BiayaPerkaraDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new BiayaPerkaraModel();
        $this->detailModel = new BiayaPerkaraDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'biaya_perkara'; }
    protected function parentTitle(): string { return 'Biaya Perkara'; }
    protected function parentGroup(): string { return 'Perkara & Layanan Publik'; }
    protected function parentRoute(): string { return 'biayaperkara'; }
    protected function parentDescription(): string { return 'Kelola tautan laporan bulanan keuangan biaya perkara.'; }

    protected function statusAlertText(int $tahun): ?array
    {
        $bulan  = sipeta_month_name((int) date('n'));
        $exists = $this->model->hasMonthDetailForYear($tahun, $bulan);

        return [
            'ok'      => $exists,
            'message' => $exists
                ? "Laporan Biaya Perkara bulan {$bulan} {$tahun} sudah diunggah."
                : "Laporan Biaya Perkara bulan {$bulan} {$tahun} belum diunggah.",
        ];
    }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('biayaperkara'))->with('error', 'Data Biaya Perkara tidak ditemukan.');
        }

        return view('administrator/crud/v_month_link_detail', [
            'title'     => 'Detail Biaya Perkara Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Perkara & Layanan Publik',
            'child'     => 'Detail Biaya Perkara Tahun ' . $parent['tahun'],
            'route'     => 'biayaperkara',
            'label'     => 'Biaya Perkara',
            'parentRow' => $parent,
            'fkField'   => 'id_biaya_perkara',
            'details'   => $this->detailModel->findByParent($id),
            'months'    => sipeta_months(),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_biaya_perkara');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('biayaperkara'))->with('error', 'Periode Biaya Perkara tidak ditemukan.');
        }

        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsMonth($parentId, $bulan)) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('error', "Laporan bulan {$bulan} sudah ada untuk tahun ini.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_biaya_perkara' => $parentId, 'bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->with('success', 'Dokumen Biaya Perkara berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('biayaperkara'))->with('error', 'Detail Biaya Perkara tidak ditemukan.');
        }

        $parentId  = (int) $existing['id_biaya_perkara'];
        $monthsCsv = implode(',', sipeta_months());
        $rules     = [
            'bulan'   => ['label' => 'Bulan', 'rules' => ['required', "in_list[{$monthsCsv}]"]],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $bulan = (string) $this->request->getPost('bulan');
        if ($this->detailModel->existsMonth($parentId, $bulan, $id)) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('error', "Laporan bulan {$bulan} sudah ada untuk tahun ini.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['bulan' => $bulan, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->with('success', 'Dokumen Biaya Perkara berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('biayaperkara'))->with('error', 'Detail Biaya Perkara tidak ditemukan.');
        }

        $parentId = (int) $existing['id_biaya_perkara'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('biayaperkara/detail/' . $parentId))->with('success', 'Dokumen Biaya Perkara berhasil dihapus.');
    }
}
