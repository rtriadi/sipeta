<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\DipaDetailModel;
use App\Models\DipaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Dipa extends BaseYearlyParentController
{
    private DipaModel $model;
    private DipaDetailModel $detailModel;

    public function __construct()
    {
        $this->model       = new DipaModel();
        $this->detailModel = new DipaDetailModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'dipa'; }
    protected function parentTitle(): string { return 'DIPA'; }
    protected function parentGroup(): string { return 'Keuangan & Anggaran'; }
    protected function parentRoute(): string { return 'dipa'; }
    protected function parentDescription(): string { return 'Kelola periode tahun dan tautan dokumen DIPA 01 & DIPA 04.'; }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('dipa'))->with('error', 'Data DIPA tidak ditemukan.');
        }

        return view('administrator/crud/v_dipa_link_detail', [
            'title'       => 'Detail DIPA Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'      => 'Keuangan & Anggaran',
            'child'       => 'Detail DIPA Tahun ' . $parent['tahun'],
            'route'       => 'dipa',
            'label'       => 'DIPA',
            'parentRow'   => $parent,
            'fkField'     => 'id_dipa',
            'details'     => $this->detailModel->findByParent($id),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_dipa');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('dipa'))->with('error', 'Periode DIPA tidak ditemukan.');
        }

        $rules = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa)) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('error', "Dokumen DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert(['id_dipa' => $parentId, 'dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('dipa/detail/' . $parentId))->with('success', 'Dokumen DIPA berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('dipa'))->with('error', 'Detail DIPA tidak ditemukan.');
        }

        $parentId = (int) $existing['id_dipa'];
        $rules    = [
            'dipa'    => ['label' => 'Kode DIPA', 'rules' => ['required', 'in_list[01,04]']],
            'laporan' => ['label' => 'Tautan Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dipa = (string) $this->request->getPost('dipa');
        if ($this->detailModel->existsDipa($parentId, $dipa, $id)) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('error', "Dokumen DIPA {$dipa} untuk tahun ini sudah ada.");
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('dipa/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, ['dipa' => $dipa, 'laporan' => $safeUrl]);

        return redirect()->to(base_url('dipa/detail/' . $parentId))->with('success', 'Dokumen DIPA berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('dipa'))->with('error', 'Detail DIPA tidak ditemukan.');
        }

        $parentId = (int) $existing['id_dipa'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('dipa/detail/' . $parentId))->with('success', 'Dokumen DIPA berhasil dihapus.');
    }
}
