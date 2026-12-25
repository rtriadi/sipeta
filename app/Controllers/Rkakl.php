<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\RkaklDetailModel;
use App\Models\RkaklModel;
use CodeIgniter\HTTP\RedirectResponse;

class Rkakl extends BaseYearlyParentController
{
    private RkaklModel $model;
    private RkaklDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new RkaklModel();
        $this->detailModel = new RkaklDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'rkakl'; }
    protected function parentTitle(): string { return 'RKA-KL'; }
    protected function parentGroup(): string { return 'Keuangan & Anggaran'; }
    protected function parentRoute(): string { return 'rkakl'; }
    protected function parentDescription(): string { return 'Kelola periode tahun dan tautan dokumen RKA-KL DIPA 01 & DIPA 04.'; }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('rkakl'))->with('error', 'Data RKA-KL tidak ditemukan.');
        }

        return view('administrator/crud/v_dipa_link_detail', [
            'title'     => 'Detail RKA-KL Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Keuangan & Anggaran',
            'child'     => 'Detail RKA-KL Tahun ' . $parent['tahun'],
            'route'     => 'rkakl',
            'label'     => 'RKA-KL',
            'parentRow' => $parent,
            'fkField'   => 'id_rkakl',
            'details'   => $this->detailModel->findByParent($id),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_rkakl');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('rkakl'))->with('error', 'Periode RKA-KL tidak ditemukan.');
        }

        $rules = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa)) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('error', "Dokumen RKA-KL DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_rkakl' => $parentId, 'dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('rkakl/detail/' . $parentId))->with('success', 'Dokumen RKA-KL berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('rkakl'))->with('error', 'Detail RKA-KL tidak ditemukan.');
        }

        $parentId = (int) $existing['id_rkakl'];
        $rules    = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa, $id)) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('error', "Dokumen RKA-KL DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('rkakl/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('rkakl/detail/' . $parentId))->with('success', 'Dokumen RKA-KL berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('rkakl'))->with('error', 'Detail RKA-KL tidak ditemukan.');
        }

        $parentId = (int) $existing['id_rkakl'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('rkakl/detail/' . $parentId))->with('success', 'Dokumen RKA-KL berhasil dihapus.');
    }
}
