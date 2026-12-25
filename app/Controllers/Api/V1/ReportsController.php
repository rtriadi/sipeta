<?php

namespace App\Controllers\Api\V1;

use App\Services\ReportApiService;
use App\Services\TransparencyService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ReportCatalog;

/**
 * Unified RESTful controller serving all 16 SIPETA transparency datasets
 * with nested details, strict validation, conflict detection, and cascading deletes.
 */
class ReportsController extends BaseApiController
{
    private ReportCatalog $catalog;
    private ReportApiService $apiService;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->catalog    = config(ReportCatalog::class);
        $this->apiService = new ReportApiService();
        $this->db         = \Config\Database::connect();
    }

    /**
     * GET /api/v1/reports — Discovery index of all datasets with available years and record counts.
     */
    public function catalog(): ResponseInterface
    {
        $stats = (new TransparencyService())->getCatalogStats();
        $items = [];

        foreach ($this->catalog->reports as $slug => $def) {
            $items[] = [
                'slug'            => $slug,
                'title'           => $def['title'],
                'full_title'      => $def['full_title'],
                'category'        => $def['category'],
                'category_label'  => $def['category_lbl'],
                'period_type'     => $def['period_type'],
                'has_details'     => $def['detail_table'] !== null,
                'description'     => $def['description'],
                'total_records'   => $stats[$slug]['total'] ?? 0,
                'available_years' => $stats[$slug]['years'] ?? [],
                'endpoint'        => base_url('api/v1/' . $slug),
            ];
        }

        return $this->respondItem(['resources' => $items, 'total' => count($items)], 200, [], true);
    }

    /**
     * GET /api/v1/{slug}
     */
    public function index(string $slug): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $tahun = $this->request->getGet('tahun');
        if ($tahun !== null && trim((string) $tahun) !== '') {
            if (! ctype_digit(trim((string) $tahun)) || (int) $tahun < 2000 || (int) $tahun > 2100) {
                return $this->respondProblem(
                    422,
                    'Validation Failed',
                    'Parameter tahun harus berupa 4 digit angka antara 2000 dan 2100.',
                    'validation-failed',
                    ['tahun' => 'Tahun harus berupa 4 digit angka antara 2000 dan 2100.']
                );
            }
        }

        $result = $this->apiService->listResource($slug, (array) $this->request->getGet());

        return $this->respondCollection($result['data'], $result['meta'], true);
    }

    /**
     * GET /api/v1/{slug}/{id}
     */
    public function show(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $includeDetails = ($this->request->getGet('include') ?? 'details') !== 'none';
        $item           = $this->apiService->getResourceById($slug, $id, $includeDetails);

        if ($item === null) {
            return $this->respondProblem(404, 'Not Found', "Data {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        return $this->respondItem($item, 200, [], true);
    }

    /**
     * POST /api/v1/{slug} [api_auth:admin]
     */
    public function create(string $slug): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Format JSON tidak valid.', 'invalid-json');
        }

        [$data, $errors] = $this->validateParentPayload($def, $payload, null);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data yang dikirim tidak valid.', 'validation-failed', $errors);
        }

        if ($this->isDuplicateParent($def, $data, null)) {
            return $this->respondProblem(409, 'Conflict', "Data {$def['title']} untuk periode tersebut sudah ada.", 'duplicate-period');
        }

        $now                = date('Y-m-d H:i:s');
        $data['created_at'] = $now;
        $data['updated_at'] = $now;

        $this->db->table($def['table'])->insert($data);
        $newId   = (int) $this->db->insertID();
        $created = $this->apiService->getResourceById($slug, $newId, true) ?? ['id' => $newId];

        return $this->respondCreated($created, base_url("api/v1/{$slug}/{$newId}"));
    }

    /**
     * PUT|PATCH /api/v1/{slug}/{id} [api_auth:admin]
     */
    public function update(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $existing = $this->db->table($def['table'])->where('id', $id)->get()->getRowArray();
        if ($existing === null) {
            return $this->respondProblem(404, 'Not Found', "Data {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Format JSON tidak valid.', 'invalid-json');
        }

        // For PATCH, merge unspecified fields from existing row
        if (strtoupper($this->request->getMethod()) === 'PATCH') {
            $payload = array_merge($existing, $payload);
        }

        [$data, $errors] = $this->validateParentPayload($def, $payload, $id);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data yang dikirim tidak valid.', 'validation-failed', $errors);
        }

        if ($this->isDuplicateParent($def, $data, $id)) {
            return $this->respondProblem(409, 'Conflict', "Data {$def['title']} untuk periode tersebut sudah ada.", 'duplicate-period');
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->table($def['table'])->where('id', $id)->update($data);

        $updated = $this->apiService->getResourceById($slug, $id, true) ?? ['id' => $id];

        return $this->respondItem($updated, 200);
    }

    /**
     * DELETE /api/v1/{slug}/{id} [api_auth:admin]
     */
    public function delete(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $existing = $this->db->table($def['table'])->where('id', $id)->get()->getRowArray();
        if ($existing === null) {
            return $this->respondProblem(404, 'Not Found', "Data {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $this->db->transStart();
        if ($def['detail_table'] !== null && $def['detail_fk'] !== null) {
            $this->db->table($def['detail_table'])->where($def['detail_fk'], $id)->delete();
        }
        $this->db->table($def['table'])->where('id', $id)->delete();
        $this->db->transComplete();

        return $this->respondNoContent();
    }

    /**
     * GET /api/v1/{slug}/{id}/details
     */
    public function listDetails(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null || $def['detail_table'] === null) {
            return $this->respondProblem(404, 'Not Found', "Resource detail untuk '{$slug}' tidak tersedia.", 'resource-not-found');
        }

        $parent = $this->apiService->getResourceById($slug, $id, true);
        if ($parent === null) {
            return $this->respondProblem(404, 'Not Found', "Data induk {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        return $this->respondItem([
            'parent_id' => $id,
            'details'   => $parent['details'] ?? [],
        ], 200, [], true);
    }

    /**
     * POST /api/v1/{slug}/{id}/details [api_auth:admin]
     */
    public function createDetail(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null || $def['detail_table'] === null || $def['detail_fk'] === null) {
            return $this->respondProblem(404, 'Not Found', "Resource detail untuk '{$slug}' tidak tersedia.", 'resource-not-found');
        }

        $parent = $this->db->table($def['table'])->where('id', $id)->get()->getRowArray();
        if ($parent === null) {
            return $this->respondProblem(404, 'Not Found', "Data induk {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Format JSON tidak valid.', 'invalid-json');
        }

        [$data, $errors] = $this->validateDetailPayload($def, $payload);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data detail tidak valid.', 'validation-failed', $errors);
        }

        $now                     = date('Y-m-d H:i:s');
        $data[$def['detail_fk']] = $id;
        $data['created_at']      = $now;
        $data['updated_at']      = $now;

        $this->db->table($def['detail_table'])->insert($data);
        $detailId = (int) $this->db->insertID();
        $row      = $this->db->table($def['detail_table'])->where('id', $detailId)->get()->getRowArray() ?? ['id' => $detailId];
        $row['id'] = (int) $row['id'];

        return $this->respondCreated($row, base_url("api/v1/{$slug}/{$id}/details/{$detailId}"));
    }

    /**
     * DELETE /api/v1/{slug}/{id}/details/{detailId} [api_auth:admin]
     */
    public function deleteDetail(string $slug, int $id, int $detailId): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null || $def['detail_table'] === null || $def['detail_fk'] === null) {
            return $this->respondProblem(404, 'Not Found', "Resource detail untuk '{$slug}' tidak tersedia.", 'resource-not-found');
        }

        $row = $this->db->table($def['detail_table'])
            ->where('id', $detailId)
            ->where($def['detail_fk'], $id)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->respondProblem(404, 'Not Found', "Detail dengan ID {$detailId} tidak ditemukan pada induk {$id}.", 'not-found');
        }

        $this->db->table($def['detail_table'])->where('id', $detailId)->delete();

        return $this->respondNoContent();
    }

    /**
     * @param array<string, mixed> $def
     * @param array<string, mixed> $payload
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function validateParentPayload(array $def, array $payload, ?int $excludeId): array
    {
        $errors = [];
        $data   = [];

        $tahun = $payload['tahun'] ?? null;
        if ($tahun === null || ! is_numeric($tahun) || (int) $tahun < 2000 || (int) $tahun > 2100) {
            $errors['tahun'] = 'Tahun wajib berupa angka 4 digit antara 2000 dan 2100.';
        } else {
            $data['tahun'] = in_array($def['slug'], ['pengaduan', 'realisasi-anggaran', 'keuangan-perkara'], true)
                ? (string) ((int) $tahun)
                : (int) $tahun;
        }

        $months = sipeta_months();
        if (in_array('bulan', $def['fields'], true)) {
            $bulan = trim((string) ($payload['bulan'] ?? ''));
            if (! in_array($bulan, $months, true)) {
                $errors['bulan'] = 'Bulan harus salah satu dari Januari sampai Desember.';
            } else {
                $data['bulan'] = $bulan;
            }
        }

        if (in_array('semester', $def['fields'], true)) {
            $sem = trim((string) ($payload['semester'] ?? ''));
            if (! in_array($sem, ['Semester I', 'Semester II'], true)) {
                $errors['semester'] = 'Semester harus "Semester I" atau "Semester II".';
            } else {
                $data['semester'] = $sem;
            }
        }

        if (in_array('nama', $def['fields'], true)) {
            $nama = trim((string) ($payload['nama'] ?? ''));
            if ($nama === '' || mb_strlen($nama) > 255) {
                $errors['nama'] = 'Nama laporan wajib diisi (maksimal 255 karakter).';
            } else {
                $data['nama'] = $nama;
            }
        }

        if (in_array('laporan', $def['fields'], true)) {
            $url = safe_external_url((string) ($payload['laporan'] ?? ''));
            if ($url === null) {
                $errors['laporan'] = 'Tautan laporan wajib berupa URL http:// atau https:// yang valid.';
            } else {
                $data['laporan'] = $url;
            }
        }

        if ($def['slug'] === 'realisasi-anggaran') {
            foreach (['satuan_kerja' => 'Satuan Kerja', 'k_l' => 'Kementerian / Lembaga', 'unit_organisasi' => 'Unit Organisasi'] as $field => $label) {
                $val = trim((string) ($payload[$field] ?? ''));
                if ($val === '' || mb_strlen($val) > 255) {
                    $errors[$field] = "{$label} wajib diisi.";
                } else {
                    $data[$field] = $val;
                }
            }
        }

        if ($def['slug'] === 'pengaduan') {
            foreach (['jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim'] as $intCol) {
                $v = $payload[$intCol] ?? null;
                if ($v === null || ! is_numeric($v) || (int) $v < 0) {
                    $errors[$intCol] = "Kolom {$intCol} wajib berupa bilangan bulat >= 0.";
                } else {
                    $data[$intCol] = (int) $v;
                }
            }
            $data['ket'] = trim((string) ($payload['ket'] ?? ''));
        }

        if ($def['slug'] === 'keuangan-perkara') {
            $moneyCols = array_values(array_diff($def['fields'], ['id', 'bulan', 'tahun', 'created_at', 'updated_at']));
            foreach ($moneyCols as $col) {
                $data[$col] = sanitize_spreadsheet_cell($payload[$col] ?? '0', true);
            }
        }

        return [$data, $errors];
    }

    /**
     * @param array<string, mixed> $def
     * @param array<string, mixed> $data
     */
    private function isDuplicateParent(array $def, array $data, ?int $excludeId): bool
    {
        $b = $this->db->table($def['table'])->where('tahun', $data['tahun']);
        if (isset($data['bulan'])) {
            $b->where('bulan', $data['bulan']);
        }
        if (isset($data['semester'])) {
            $b->where('semester', $data['semester']);
        }
        if ($excludeId !== null) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }

    /**
     * @param array<string, mixed> $def
     * @param array<string, mixed> $payload
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function validateDetailPayload(array $def, array $payload): array
    {
        $errors = [];
        $data   = [];

        if (in_array('dipa', $def['detail_fields'], true)) {
            $dipa = trim((string) ($payload['dipa'] ?? ''));
            if (! in_array($dipa, ['01', '04'], true)) {
                $errors['dipa'] = 'Kode DIPA harus "01" atau "04".';
            } else {
                $data['dipa'] = $dipa;
            }
        }

        if (in_array('bulan', $def['detail_fields'], true)) {
            $bulan = trim((string) ($payload['bulan'] ?? ''));
            if (! in_array($bulan, sipeta_months(), true)) {
                $errors['bulan'] = 'Bulan harus salah satu dari Januari sampai Desember.';
            } else {
                $data['bulan'] = $bulan;
            }
        }

        if (in_array('nama', $def['detail_fields'], true)) {
            $nama = trim((string) ($payload['nama'] ?? ''));
            if ($nama === '') {
                $errors['nama'] = 'Nama wajib diisi.';
            } else {
                $data['nama'] = $nama;
            }
        }

        if (in_array('jabatan', $def['detail_fields'], true)) {
            $jabatan = trim((string) ($payload['jabatan'] ?? ''));
            if ($jabatan === '') {
                $errors['jabatan'] = 'Jabatan wajib diisi.';
            } else {
                $data['jabatan'] = $jabatan;
            }
        }

        if (in_array('laporan', $def['detail_fields'], true)) {
            $url = safe_external_url((string) ($payload['laporan'] ?? ''));
            if ($url === null) {
                $errors['laporan'] = 'Tautan laporan wajib berupa URL http:// atau https:// yang valid.';
            } else {
                $data['laporan'] = $url;
            }
        }

        if ($def['slug'] === 'realisasi-anggaran') {
            $uraian = trim((string) ($payload['uraian_belanja'] ?? ''));
            if ($uraian === '') {
                $errors['uraian_belanja'] = 'Uraian belanja wajib diisi.';
            } else {
                $data['uraian_belanja'] = sanitize_spreadsheet_cell($uraian);
                foreach (array_diff($def['detail_fields'], ['id', 'id_realisasi_anggaran', 'uraian_belanja', 'created_at', 'updated_at']) as $col) {
                    $data[$col] = sanitize_spreadsheet_cell($payload[$col] ?? '0', true);
                }
            }
        }

        if ($def['slug'] === 'realisasi-pnbp') {
            $uraian = trim((string) ($payload['uraian_jenis_pnbp'] ?? ''));
            if ($uraian === '') {
                $errors['uraian_jenis_pnbp'] = 'Uraian jenis PNBP wajib diisi.';
            } else {
                $data['map']               = sanitize_spreadsheet_cell($payload['map'] ?? '');
                $data['uraian_jenis_pnbp'] = sanitize_spreadsheet_cell($uraian);
                $data['umum']              = sanitize_spreadsheet_cell($payload['umum'] ?? '0', true);
                $data['fungsional']        = sanitize_spreadsheet_cell($payload['fungsional'] ?? '0', true);
                $data['jumlah']            = sanitize_spreadsheet_cell($payload['jumlah'] ?? '0', true);
            }
        }

        return [$data, $errors];
    }
}
