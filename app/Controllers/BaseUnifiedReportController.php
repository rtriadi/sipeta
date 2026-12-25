<?php

namespace App\Controllers;

use App\Models\LaporanDokumenModel;
use App\Models\LaporanTahunModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ReportCatalog;
use RuntimeException;

/**
 * Unified 2-step admin CRUD controller shared by all 16 SIPETA transparency reports:
 * Step 1: Create/manage report Year (`laporan_tahun`)
 * Step 2: Inside each Year detail page, add Document Name + Google Drive/HTTPS Link (`laporan_dokumen`)
 */
abstract class BaseUnifiedReportController extends BaseAdminCrudController
{
    protected LaporanTahunModel $yearModel;
    protected LaporanDokumenModel $docModel;

    public function __construct()
    {
        $this->yearModel = new LaporanTahunModel();
        $this->docModel  = new LaporanDokumenModel();
    }

    abstract protected function reportSlug(): string;

    /**
     * @return array<string, mixed>
     */
    protected function reportDef(): array
    {
        $def = config(ReportCatalog::class)->findBySlug($this->reportSlug());
        if ($def === null) {
            throw new RuntimeException('Unknown report slug: ' . $this->reportSlug());
        }

        return $def;
    }

    public function index(): string
    {
        $def   = $this->reportDef();
        $slug  = (string) $def['slug'];
        $route = (string) $def['admin_route'];
        $title = (string) $def['title'];
        $tahun = (int) date('Y');

        $hasYear = $this->yearModel->existsForSlugAndYear($slug, $tahun);
        $hasDocs = $hasYear && $this->yearModel->hasDocumentsForYear($slug, $tahun);

        if ($hasDocs) {
            $statusAlert = [
                'ok'      => true,
                'message' => "Dokumen {$title} tahun {$tahun} sudah terunggah.",
            ];
        } elseif ($hasYear) {
            $statusAlert = [
                'ok'      => false,
                'message' => "Periode {$title} tahun {$tahun} sudah dibuat, tetapi belum ada dokumen yang ditambahkan. Klik Kelola Dokumen untuk melengkapi.",
            ];
        } else {
            $statusAlert = [
                'ok'      => false,
                'message' => "Periode {$title} tahun {$tahun} belum dibuat. Klik Tambah Tahun untuk memulai.",
            ];
        }

        return view('administrator/crud/v_yearly_parent', [
            'title'       => $title . ' - SIPETA',
            'parent'      => (string) $def['category_lbl'],
            'child'       => $title,
            'description' => (string) $def['description'],
            'route'       => $route,
            'statusAlert' => $statusAlert,
            'tahunNow'    => $tahun,
        ]);
    }

    public function show(): ResponseInterface
    {
        return $this->jsonTablePage($this->yearModel->fetchTablePageForSlug($this->request, $this->reportSlug()));
    }

    public function store(): ResponseInterface
    {
        $slug  = $this->reportSlug();
        $route = (string) $this->reportDef()['admin_route'];

        $rules = [
            'tahun' => [
                'label' => 'Tahun',
                'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali tahun yang dimasukkan.', $this->validator->getErrors(), 422);
        }

        $tahun = (int) $this->request->getPost('tahun');
        if ($this->yearModel->existsForSlugAndYear($slug, $tahun)) {
            return $this->jsonFail(
                'Periode untuk tahun tersebut sudah ada.',
                ['tahun' => 'Data untuk tahun ' . $tahun . ' sudah ada.'],
                422
            );
        }

        $id = (int) $this->yearModel->insert([
            'jenis_laporan' => $slug,
            'tahun'         => $tahun,
        ], true);

        return $this->jsonOk('Periode tahun ' . $tahun . ' berhasil ditambahkan.', [
            'id'         => $id,
            'detail_url' => base_url($route . '/detail/' . $id),
        ], 201);
    }

    public function edit(): ResponseInterface
    {
        $id  = (int) ($this->request->getPost('id') ?? $this->request->getGet('id') ?? 0);
        $row = $id > 0 ? $this->yearModel->findForSlug($this->reportSlug(), $id) : null;
        if ($row === null) {
            return $this->jsonFail('Data tahun tidak ditemukan.', [], 404);
        }

        return $this->jsonOk('Data ditemukan.', $row);
    }

    public function update(): ResponseInterface
    {
        $slug = $this->reportSlug();
        $id   = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->yearModel->findForSlug($slug, $id) === null) {
            return $this->jsonFail('Data tahun tidak ditemukan.', [], 404);
        }

        $rules = [
            'tahun' => [
                'label' => 'Tahun',
                'rules' => ['required', 'integer', 'greater_than_equal_to[2000]', 'less_than_equal_to[2100]'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->jsonFail('Periksa kembali tahun yang dimasukkan.', $this->validator->getErrors(), 422);
        }

        $tahun = (int) $this->request->getPost('tahun');
        if ($this->yearModel->existsForSlugAndYear($slug, $tahun, $id)) {
            return $this->jsonFail(
                'Periode untuk tahun tersebut sudah ada.',
                ['tahun' => 'Data untuk tahun ' . $tahun . ' sudah ada.'],
                422
            );
        }

        $this->yearModel->update($id, ['tahun' => $tahun]);

        return $this->jsonOk('Periode tahun berhasil diperbarui.');
    }

    public function destroy(): ResponseInterface
    {
        $slug = $this->reportSlug();
        $id   = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->yearModel->findForSlug($slug, $id) === null) {
            return $this->jsonFail('Data tahun tidak ditemukan.', [], 404);
        }

        if (! $this->yearModel->deleteWithDocuments($slug, $id)) {
            return $this->jsonFail('Gagal menghapus data tahun beserta dokumennya.', [], 500);
        }

        return $this->jsonOk('Periode tahun beserta seluruh dokumennya berhasil dihapus.');
    }

    public function detail(int $id): string|RedirectResponse
    {
        $def    = $this->reportDef();
        $slug   = (string) $def['slug'];
        $route  = (string) $def['admin_route'];
        $title  = (string) $def['title'];
        $parent = $this->yearModel->findForSlug($slug, $id);

        if ($parent === null) {
            return redirect()->to(base_url($route))->with('error', "Data {$title} tidak ditemukan.");
        }

        return view('administrator/crud/v_unified_doc_detail', [
            'title'       => "Dokumen {$title} Tahun {$parent['tahun']} - SIPETA",
            'parent'      => (string) $def['category_lbl'],
            'child'       => "Dokumen {$title} Tahun {$parent['tahun']}",
            'route'       => $route,
            'label'       => $title,
            'fullTitle'   => (string) $def['full_title'],
            'description' => (string) $def['description'],
            'parentRow'   => $parent,
            'details'     => $this->docModel->findByYearId($id),
        ]);
    }

    public function tambah(): RedirectResponse
    {
        $def      = $this->reportDef();
        $slug     = (string) $def['slug'];
        $route    = (string) $def['admin_route'];
        $title    = (string) $def['title'];
        $parentId = (int) $this->request->getPost('id_laporan_tahun');

        if ($parentId <= 0 || $this->yearModel->findForSlug($slug, $parentId) === null) {
            return redirect()->to(base_url($route))->with('error', "Periode {$title} tidak ditemukan.");
        }

        $rules = [
            'nama'    => ['label' => 'Nama Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Google Drive / URL', 'rules' => ['required', 'string', 'max_length[500]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url($route . '/detail/' . $parentId))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url($route . '/detail/' . $parentId))
                ->withInput()
                ->with('error', 'Tautan dokumen harus berupa URL https:// atau http:// yang valid (misalnya tautan Google Drive).');
        }

        $this->docModel->insert([
            'id_laporan_tahun' => $parentId,
            'nama'             => trim((string) $this->request->getPost('nama')),
            'laporan'          => $safeUrl,
        ]);
        $this->yearModel->touchUpdatedAt($parentId);

        return redirect()->to(base_url($route . '/detail/' . $parentId))
            ->with('success', "Dokumen {$title} berhasil ditambahkan.");
    }

    public function ubah(): RedirectResponse
    {
        $def      = $this->reportDef();
        $slug     = (string) $def['slug'];
        $route    = (string) $def['admin_route'];
        $title    = (string) $def['title'];
        $id       = (int) $this->request->getPost('id');
        $existing = $id > 0 ? $this->docModel->findForSlug($slug, $id) : null;

        if ($existing === null) {
            return redirect()->to(base_url($route))->with('error', "Dokumen {$title} tidak ditemukan.");
        }

        $parentId = (int) $existing['id_laporan_tahun'];
        $rules    = [
            'nama'    => ['label' => 'Nama Dokumen', 'rules' => ['required', 'string', 'max_length[255]']],
            'laporan' => ['label' => 'Tautan Google Drive / URL', 'rules' => ['required', 'string', 'max_length[500]']],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(base_url($route . '/detail/' . $parentId))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $safeUrl = $this->validateExternalUrl((string) $this->request->getPost('laporan'));
        if ($safeUrl === null) {
            return redirect()->to(base_url($route . '/detail/' . $parentId))
                ->withInput()
                ->with('error', 'Tautan dokumen harus berupa URL https:// atau http:// yang valid (misalnya tautan Google Drive).');
        }

        $this->docModel->update($id, [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'laporan' => $safeUrl,
        ]);
        $this->yearModel->touchUpdatedAt($parentId);

        return redirect()->to(base_url($route . '/detail/' . $parentId))
            ->with('success', "Dokumen {$title} berhasil diperbarui.");
    }

    public function hapus(int $id): RedirectResponse
    {
        $def      = $this->reportDef();
        $slug     = (string) $def['slug'];
        $route    = (string) $def['admin_route'];
        $title    = (string) $def['title'];
        $existing = $this->docModel->findForSlug($slug, $id);

        if ($existing === null) {
            return redirect()->to(base_url($route))->with('error', "Dokumen {$title} tidak ditemukan.");
        }

        $parentId = (int) $existing['id_laporan_tahun'];
        $this->docModel->delete($id);
        $this->yearModel->touchUpdatedAt($parentId);

        return redirect()->to(base_url($route . '/detail/' . $parentId))
            ->with('success', "Dokumen {$title} berhasil dihapus.");
    }
}
