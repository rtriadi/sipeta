<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\CalkDetailModel;
use App\Models\CalkModel;
use CodeIgniter\HTTP\RedirectResponse;

class Calk extends BaseYearlyParentController
{
    private CalkModel $model;
    private CalkDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new CalkModel();
        $this->detailModel = new CalkDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'calk'; }
    protected function parentTitle(): string { return 'CALK'; }
    protected function parentGroup(): string { return 'Keuangan & Anggaran'; }
    protected function parentRoute(): string { return 'calk'; }
    protected function parentDescription(): string { return 'Kelola Catatan atas Laporan Keuangan (CALK) DIPA 01 & DIPA 04 per tahun.'; }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('calk'))->with('error', 'Data CALK tidak ditemukan.');
        }

        return view('administrator/crud/v_dipa_link_detail', [
            'title'     => 'Detail CALK Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Keuangan & Anggaran',
            'child'     => 'Detail CALK Tahun ' . $parent['tahun'],
            'route'     => 'calk',
            'label'     => 'CALK',
            'parentRow' => $parent,
            'fkField'   => 'id_calk',
            'details'   => $this->detailModel->findByParent($id),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_calk');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('calk'))->with('error', 'Periode CALK tidak ditemukan.');
        }

        $rules = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa)) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('error', "Dokumen CALK DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_calk' => $parentId, 'dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('calk/detail/' . $parentId))->with('success', 'Dokumen CALK berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('calk'))->with('error', 'Detail CALK tidak ditemukan.');
        }

        $parentId = (int) $existing['id_calk'];
        $rules    = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa, $id)) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('error', "Dokumen CALK DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('calk/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('calk/detail/' . $parentId))->with('success', 'Dokumen CALK berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('calk'))->with('error', 'Detail CALK tidak ditemukan.');
        }

        $parentId = (int) $existing['id_calk'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('calk/detail/' . $parentId))->with('success', 'Dokumen CALK berhasil dihapus.');
    }
}
