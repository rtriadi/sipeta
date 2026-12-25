<?php

namespace App\Controllers;

use App\Models\KeuanganPerkaraModel;
use App\Services\ExcelImportService;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;

class KeuanganPerkara extends BaseController
{
    private KeuanganPerkaraModel $model;

    public function __construct()
    {
        $this->model = new KeuanganPerkaraModel();
    }

    public function index(): string
    {
        return view('administrator/laporan_keuangan_perkara/laporan_biaya_perkara/v_keuangan_perkara', [
            'title'            => 'Keuangan Perkara (Rincian) - SIPETA',
            'parent'           => 'Perkara & Layanan Publik',
            'child'            => 'Keuangan Perkara (Rincian)',
            'keuangan_perkara' => $this->model->orderBy('tahun', 'DESC')->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function importExcel(): RedirectResponse
    {
        $validation = service('validation');
        if (! $validation->run([], 'fileexcel')) {
            return redirect()->to(base_url('keuanganperkara'))
                ->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('fileexcel');
        if ($file === null) {
            return redirect()->to(base_url('keuanganperkara'))->with('error', 'File Excel tidak ditemukan.');
        }

        try {
            $result = (new ExcelImportService())->importKeuanganPerkara($file);

            return redirect()->to(base_url('keuanganperkara'))
                ->with('success', "Impor selesai: {$result['inserted']} data baru ditambahkan, {$result['updated']} data diperbarui.");
        } catch (Throwable $e) {
            log_message('error', 'KeuanganPerkara import failed: ' . $e->getMessage());

            return redirect()->to(base_url('keuanganperkara'))
                ->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($this->model->find($id) === null) {
            return redirect()->to(base_url('keuanganperkara'))->with('error', 'Data tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to(base_url('keuanganperkara'))->with('success', 'Data Keuangan Perkara berhasil dihapus.');
    }
}
