<?php

namespace App\Services;

use App\Models\RealisasiAnggaranModel;
use App\Models\RealisasiPnbpModel;
use Config\ReportCatalog;

/**
 * Clean RESTful data access, DTO serialization, pagination, filtering, sorting,
 * and backward-compatible legacy flat export for all 16 SIPETA transparency datasets.
 */
class ReportApiService
{
    private ReportCatalog $catalog;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->catalog = config(ReportCatalog::class);
        $this->db      = \Config\Database::connect();
    }

    /**
     * Fetch a paginated, filtered, sorted collection for /api/v1/{slug}.
     * Uses explicit column selection and 2-query eager loading so parent rows with 0 details are never dropped
     * and parent/detail `id` fields never collide.
     *
     * @param array<string, mixed> $params
     * @return array{data: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    public function listResource(string $slug, array $params): array
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return ['data' => [], 'meta' => ['page' => 1, 'per_page' => 25, 'total' => 0, 'total_pages' => 0]];
        }

        $page           = max(1, (int) ($params['page'] ?? 1));
        $perPage        = (int) ($params['per_page'] ?? 25);
        $perPage        = max(1, min(100, $perPage));
        $includeDetails = ($params['include'] ?? 'details') !== 'none';

        $builder = $this->db->table($def['table'])->select(implode(', ', $def['fields']));

        if (isset($params['tahun']) && trim((string) $params['tahun']) !== '') {
            $builder->where('tahun', (int) $params['tahun']);
        }
        if (isset($params['bulan']) && trim((string) $params['bulan']) !== '' && in_array('bulan', $def['fields'], true)) {
            $builder->where('bulan', trim((string) $params['bulan']));
        }
        if (isset($params['semester']) && trim((string) $params['semester']) !== '' && in_array('semester', $def['fields'], true)) {
            $builder->where('semester', trim((string) $params['semester']));
        }
        if (isset($params['q']) && trim((string) $params['q']) !== '') {
            $q           = trim((string) $params['q']);
            $textColumns = array_values(array_intersect($def['fields'], ['nama', 'bulan', 'semester', 'satuan_kerja', 'ket']));
            if ($textColumns !== []) {
                $builder->groupStart();
                foreach ($textColumns as $idx => $col) {
                    if ($idx === 0) {
                        $builder->like($col, $q);
                    } else {
                        $builder->orLike($col, $q);
                    }
                }
                $builder->groupEnd();
            }
        }

        $total = (int) $builder->countAllResults(false);

        $this->applySorting($builder, (string) ($params['sort'] ?? '-tahun,-id'), $def['sortable']);

        $offset = ($page - 1) * $perPage;
        $rows   = $builder->limit($perPage, $offset)->get()->getResultArray();
        $rows   = array_map(fn (array $r): array => $this->normalizeParentRow($def, $r), $rows);

        if ($includeDetails && $def['detail_table'] !== null && $rows !== []) {
            $rows = $this->attachDetails($def, $rows, $params);
        }

        return [
            'data' => $rows,
            'meta' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $total > 0 ? (int) ceil($total / $perPage) : 0,
            ],
        ];
    }

    /**
     * Fetch a single resource item by ID with eager-loaded details.
     *
     * @return array<string, mixed>|null
     */
    public function getResourceById(string $slug, int $id, bool $includeDetails = true): ?array
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return null;
        }

        $row = $this->db->table($def['table'])
            ->select(implode(', ', $def['fields']))
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! is_array($row)) {
            return null;
        }

        $item = $this->normalizeParentRow($def, $row);
        if ($includeDetails && $def['detail_table'] !== null) {
            $attached = $this->attachDetails($def, [$item], []);
            $item     = $attached[0];
        }

        return $item;
    }

    /**
     * Backward-compatible flat export for GET /api?kode=...&tahun=...
     * Fixes parent/detail column collisions by aliasing detail columns cleanly and capping rows safely.
     *
     * @return list<array<string, mixed>>|null
     */
    public function legacyFlatExport(string $kode, ?string $tahun = null, int $maxRows = 500): ?array
    {
        $def = $this->catalog->findByLegacyKode($kode);
        if ($def === null) {
            return null;
        }

        $maxRows = max(1, min(1000, $maxRows));

        if ($def['detail_table'] === null) {
            $builder = $this->db->table($def['table'])->select(implode(', ', $def['fields']));
            if ($tahun !== null && trim($tahun) !== '') {
                $builder->where('tahun', (int) $tahun);
            }

            return $builder->orderBy('tahun', 'DESC')->orderBy('id', 'ASC')->limit($maxRows)->get()->getResultArray();
        }

        $fk           = $def['detail_fk'];
        $parentSelect = array_map(
            static fn (string $c): string => match ($c) {
                'id'         => "p.id AS parent_id",
                'created_at' => "p.created_at AS parent_created_at",
                'updated_at' => "p.updated_at AS parent_updated_at",
                default      => "p.{$c}",
            },
            $def['fields']
        );
        $detailSelect = array_map(static fn (string $c): string => "d.{$c}", $def['detail_fields']);

        $builder = $this->db->table($def['table'] . ' AS p')
            ->select(implode(', ', array_merge($parentSelect, $detailSelect)))
            ->join($def['detail_table'] . ' AS d', "d.{$fk} = p.id", 'inner');

        if ($tahun !== null && trim($tahun) !== '') {
            $builder->where('p.tahun', (int) $tahun);
        }

        return $builder->orderBy('p.tahun', 'DESC')->orderBy('d.id', 'ASC')->limit($maxRows)->get()->getResultArray();
    }

    /**
     * @param list<string> $allowed
     */
    private function applySorting(\CodeIgniter\Database\BaseBuilder $builder, string $sortParam, array $allowed): void
    {
        $applied = false;
        foreach (explode(',', $sortParam) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            $dir = 'ASC';
            if (str_starts_with($part, '-')) {
                $dir  = 'DESC';
                $part = substr($part, 1);
            }
            if (in_array($part, $allowed, true)) {
                $builder->orderBy($part, $dir);
                $applied = true;
            }
        }

        if (! $applied) {
            $builder->orderBy('id', 'DESC');
        }
    }

    /**
     * @param array<string, mixed> $def
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function normalizeParentRow(array $def, array $row): array
    {
        $row['id'] = (int) $row['id'];
        if (isset($row['tahun'])) {
            $row['tahun'] = (int) $row['tahun'];
        }
        if (isset($row['jumlah_pengaduan'])) {
            $row['jumlah_pengaduan']     = (int) $row['jumlah_pengaduan'];
            $row['jumlah_tindak_lanjut'] = (int) $row['jumlah_tindak_lanjut'];
            $row['hakim']                = (int) $row['hakim'];
            $row['non_hakim']            = (int) $row['non_hakim'];
        }
        if (isset($row['laporan'])) {
            $row['laporan'] = safe_external_url((string) $row['laporan']);
        }

        return $row;
    }

    /**
     * @param array<string, mixed> $def
     * @param list<array<string, mixed>> $parents
     * @param array<string, mixed> $params
     * @return list<array<string, mixed>>
     */
    private function attachDetails(array $def, array $parents, array $params): array
    {
        $fk  = (string) $def['detail_fk'];
        $ids = array_map(static fn (array $p): int => (int) $p['id'], $parents);

        $builder = $this->db->table((string) $def['detail_table'])
            ->select(implode(', ', $def['detail_fields']))
            ->whereIn($fk, $ids);

        if (isset($params['dipa']) && trim((string) $params['dipa']) !== '' && in_array('dipa', $def['detail_fields'], true)) {
            $builder->where('dipa', trim((string) $params['dipa']));
        }
        if (isset($params['bulan']) && trim((string) $params['bulan']) !== '' && in_array('bulan', $def['detail_fields'], true)) {
            $builder->where('bulan', trim((string) $params['bulan']));
        }

        $detailRows = $builder->orderBy('id', 'ASC')->get()->getResultArray();
        $grouped    = [];
        foreach ($detailRows as $d) {
            $d['id'] = (int) $d['id'];
            $d[$fk]  = (int) $d[$fk];
            if (isset($d['laporan'])) {
                $d['laporan'] = safe_external_url((string) $d['laporan']);
            }
            $grouped[$d[$fk]][] = $d;
        }

        foreach ($parents as &$parent) {
            $children          = $grouped[(int) $parent['id']] ?? [];
            $parent['details'] = $children;
            if ($def['slug'] === 'realisasi-anggaran') {
                $parent['summary'] = RealisasiAnggaranModel::computeSummary($children);
            } elseif ($def['slug'] === 'realisasi-pnbp') {
                $parent['summary'] = RealisasiPnbpModel::computeSummary($children);
            }
        }
        unset($parent);

        return $parents;
    }
}
