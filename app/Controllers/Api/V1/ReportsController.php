<?php

namespace App\Controllers\Api\V1;

use App\Services\ReportApiService;
use App\Services\TransparencyService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ReportCatalog;

/**
 * Unified RESTful controller serving all 16 SIPETA transparency datasets
 * with consistent Year -> Document Links (nama + laporan URL) semantics.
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
     * GET /api/v1/reports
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
                'period_type'     => 'year',
                'has_details'     => true,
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
        if ($this->catalog->findBySlug($slug) === null) {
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

        [$tahun, $errors] = $this->validateYearPayload($payload);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data yang dikirim tidak valid.', 'validation-failed', $errors);
        }

        if ($this->isDuplicateYear($slug, $tahun, null)) {
            return $this->respondProblem(409, 'Conflict', "Data {$def['title']} untuk tahun {$tahun} sudah ada.", 'duplicate-period');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('laporan_tahun')->insert([
            'jenis_laporan' => $slug,
            'tahun'         => $tahun,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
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

        $existing = $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if ($existing === null) {
            return $this->respondProblem(404, 'Not Found', "Data {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Format JSON tidak valid.', 'invalid-json');
        }

        if (strtoupper($this->request->getMethod()) === 'PATCH') {
            $payload = array_merge($existing, $payload);
        }

        [$tahun, $errors] = $this->validateYearPayload($payload);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data yang dikirim tidak valid.', 'validation-failed', $errors);
        }

        if ($this->isDuplicateYear($slug, $tahun, $id)) {
            return $this->respondProblem(409, 'Conflict', "Data {$def['title']} untuk tahun {$tahun} sudah ada.", 'duplicate-period');
        }

        $this->db->table('laporan_tahun')
            ->where('id', $id)
            ->where('jenis_laporan', $slug)
            ->update([
                'tahun'      => $tahun,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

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

        $existing = $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if ($existing === null) {
            return $this->respondProblem(404, 'Not Found', "Data {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $this->db->transStart();
        $this->db->table('laporan_dokumen')->where('id_laporan_tahun', $id)->delete();
        $this->db->table('laporan_tahun')->where('id', $id)->where('jenis_laporan', $slug)->delete();
        $this->db->transComplete();

        return $this->respondNoContent();
    }

    /**
     * GET /api/v1/{slug}/{id}/details
     */
    public function listDetails(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $parent = $this->apiService->getResourceById($slug, $id, true);
        if ($parent === null) {
            return $this->respondProblem(404, 'Not Found', "Data induk {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        return $this->respondItem([
            'parent_id' => $id,
            'tahun'     => $parent['tahun'],
            'details'   => $parent['details'] ?? [],
        ], 200, [], true);
    }

    /**
     * POST /api/v1/{slug}/{id}/details [api_auth:admin]
     */
    public function createDetail(string $slug, int $id): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $parent = $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if ($parent === null) {
            return $this->respondProblem(404, 'Not Found', "Data induk {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Format JSON tidak valid.', 'invalid-json');
        }

        [$data, $errors] = $this->validateDocumentPayload($payload);
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data dokumen tidak valid.', 'validation-failed', $errors);
        }

        $now                      = date('Y-m-d H:i:s');
        $data['id_laporan_tahun'] = $id;
        $data['created_at']       = $now;
        $data['updated_at']       = $now;

        $this->db->table('laporan_dokumen')->insert($data);
        $detailId = (int) $this->db->insertID();
        $this->db->table('laporan_tahun')->where('id', $id)->update(['updated_at' => $now]);

        $row                     = $this->db->table('laporan_dokumen')->where('id', $detailId)->get()->getRowArray() ?? ['id' => $detailId];
        $row['id']               = (int) $row['id'];
        $row['id_laporan_tahun'] = (int) ($row['id_laporan_tahun'] ?? $id);

        return $this->respondCreated($row, base_url("api/v1/{$slug}/{$id}/details/{$detailId}"));
    }

    /**
     * DELETE /api/v1/{slug}/{id}/details/{detailId} [api_auth:admin]
     */
    public function deleteDetail(string $slug, int $id, int $detailId): ResponseInterface
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return $this->respondProblem(404, 'Not Found', "Jenis laporan '{$slug}' tidak ditemukan.", 'resource-not-found');
        }

        $parent = $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if ($parent === null) {
            return $this->respondProblem(404, 'Not Found', "Data induk {$def['title']} dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $row = $this->db->table('laporan_dokumen')
            ->where('id', $detailId)
            ->where('id_laporan_tahun', $id)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->respondProblem(404, 'Not Found', "Dokumen dengan ID {$detailId} tidak ditemukan pada tahun induk {$id}.", 'not-found');
        }

        $this->db->table('laporan_dokumen')->where('id', $detailId)->delete();
        $this->db->table('laporan_tahun')->where('id', $id)->update(['updated_at' => date('Y-m-d H:i:s')]);

        return $this->respondNoContent();
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{0: int, 1: array<string, string>}
     */
    private function validateYearPayload(array $payload): array
    {
        $tahun = $payload['tahun'] ?? null;
        if ($tahun === null || ! is_numeric($tahun) || (int) $tahun < 2000 || (int) $tahun > 2100) {
            return [0, ['tahun' => 'Tahun wajib berupa angka 4 digit antara 2000 dan 2100.']];
        }

        return [(int) $tahun, []];
    }

    private function isDuplicateYear(string $slug, int $tahun, ?int $excludeId): bool
    {
        $b = $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->where('tahun', $tahun);

        if ($excludeId !== null) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function validateDocumentPayload(array $payload): array
    {
        $errors = [];
        $data   = [];

        $nama = trim((string) ($payload['nama'] ?? ''));
        if ($nama === '' || mb_strlen($nama) > 255) {
            $errors['nama'] = 'Nama dokumen wajib diisi (maksimal 255 karakter).';
        } else {
            $data['nama'] = $nama;
        }

        $url = safe_external_url((string) ($payload['laporan'] ?? ''));
        if ($url === null || mb_strlen($url) > 500) {
            $errors['laporan'] = 'Tautan dokumen wajib berupa URL http:// atau https:// yang valid (maksimal 500 karakter).';
        } else {
            $data['laporan'] = $url;
        }

        return [$data, $errors];
    }
}
