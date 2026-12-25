<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\JabatanModel;
use App\Models\LhkpnDetailModel;
use App\Models\LhkpnModel;
use CodeIgniter\HTTP\RedirectResponse;

class Lhkpn extends BaseYearlyParentController
{
    private LhkpnModel $model;
    private LhkpnDetailModel $detailModel;
    private JabatanModel $jabatanModel;

    public function __construct()
    {
        $this->model        = new LhkpnModel();
        $this->detailModel  = new LhkpnDetailModel();
        $this->jabatanModel = new JabatanModel();
    }

    protected function parentModel(): BaseDataTableModel { return $this->model; }
    protected function deleteParentWithChildren(int $id): bool { return $this->model->deleteWithDetails($id); }
    protected function parentTable(): string { return 'lhkpn'; }
    protected function parentTitle(): string { return 'LHKPN'; }
    protected function parentGroup(): string { return 'Kinerja & Kepatuhan'; }
    protected function parentRoute(): string { return 'lhkpn'; }
    protected function parentDescription(): string { return 'Kelola bukti pelaporan LHKPN pejabat per tahun.'; }

    public function detail(int $id): string|RedirectResponse
    {
        $parent = $this->model->find($id);
        if ($parent === null) {
            return redirect()->to(base_url('lhkpn'))->with('error', 'Data LHKPN tidak ditemukan.');
        }

        return view('administrator/laporan/lhkpn/v_lhkpn_detail', [
            'title'     => 'Detail LHKPN Tahun ' . $parent['tahun'] . ' - SIPETA',
            'parent'    => 'Kinerja & Kepatuhan',
            'child'     => 'Detail LHKPN Tahun ' . $parent['tahun'],
            'parentRow' => $parent,
            'details'   => $this->detailModel->findByParent($id),
            'jabatan'   => $this->jabatanModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $parentId = (int) $this->request->getPost('id_lhkpn');
        if ($parentId <= 0 || $this->model->find($parentId) === null) {
            return redirect()->to(base_url('lhkpn'))->with('error', 'Periode LHKPN tidak ditemukan.');
        }

        $rules = [
            'nama'    => ['label' => 'Nama Pejabat', 'rules' => ['required', 'string', 'max_length[255]']],
            'jabatan' => ['label' => 'Jabatan', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Bukti LHKPN', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('lhkpn/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('lhkpn/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->insert([
            'id_lhkpn' => $parentId,
            'nama'     => trim((string) $this->request->getPost('nama')),
            'jabatan'  => trim((string) $this->request->getPost('jabatan')),
            'laporan'  => $safeUrl,
        ]);

        return redirect()->to(base_url('lhkpn/detail/' . $parentId))->with('success', 'Data LHKPN pejabat berhasil ditambahkan.');
    }

    public function ubah(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->detailModel->find($id) : null;
        if ($existing === null) {
            return redirect()->to(base_url('lhkpn'))->with('error', 'Detail LHKPN tidak ditemukan.');
        }

        $parentId = (int) $existing['id_lhkpn'];
        $rules    = [
            'nama'    => ['label' => 'Nama Pejabat', 'rules' => ['required', 'string', 'max_length[255]']],
            'jabatan' => ['label' => 'Jabatan', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Bukti LHKPN', 'rules' => ['required', 'string', 'max_length[255]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url('lhkpn/detail/' . $parentId))->withInput()->with('errors', $this->validator->getErrors());
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url('lhkpn/detail/' . $parentId))->withInput()->with('error', 'Tautan harus berupa URL http:// atau https:// yang valid.');
        }

        $this->detailModel->update($id, [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'jabatan' => trim((string) $this->request->getPost('jabatan')),
            'laporan' => $safeUrl,
        ]);

        return redirect()->to(base_url('lhkpn/detail/' . $parentId))->with('success', 'Data LHKPN pejabat berhasil diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $existing = $this->detailModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('lhkpn'))->with('error', 'Detail LHKPN tidak ditemukan.');
        }

        $parentId = (int) $existing['id_lhkpn'];
        $this->detailModel->delete($id);

        return redirect()->to(base_url('lhkpn/detail/' . $parentId))->with('success', 'Data LHKPN pejabat berhasil dihapus.');
    }
}
