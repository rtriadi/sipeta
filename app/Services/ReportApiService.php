<?php

namespace App\Services;

use Config\ReportCatalog;

/**
 * Clean RESTful data access, DTO serialization, pagination, filtering, sorting,
 * and backward-compatible legacy flat export for all 16 unified SIPETA datasets.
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
        $perPage        = max(1, min(100, (int) ($params['per_page'] ?? 25)));
        $includeDetails = ($params['include'] ?? 'details') !== 'none';

        $builder = $this->db->table('laporan_tahun')
            ->select('id, jenis_laporan, tahun, created_at, updated_at')
            ->where('jenis_laporan', $slug);

        if (isset($params['tahun']) && trim((string) $params['tahun']) !== '') {
            $builder->where('tahun', (int) $params['tahun']);
        }

        $searchQ = isset($params['q']) ? trim((string) $params['q']) : '';
        if ($searchQ !== '') {
            // Match years whose year number or child document names contain q
            $matchingYearIds = $this->db->table('laporan_dokumen AS d')
                ->select('d.id_laporan_tahun')
                ->join('laporan_tahun AS t', 't.id = d.id_laporan_tahun', 'inner')
                ->where('t.jenis_laporan', $slug)
                ->like('d.nama', $searchQ)
                ->get()
                ->getResultArray();

            $ids = array_values(array_unique(array_map(static fn (array $r): int => (int) $r['id_laporan_tahun'], $matchingYearIds)));
            $builder->groupStart();
            $builder->like('tahun', $searchQ);
            if ($ids !== []) {
                $builder->orWhereIn('id', $ids);
            }
            $builder->groupEnd();
        }

        $total = (int) $builder->countAllResults(false);
        $this->applySorting($builder, (string) ($params['sort'] ?? '-tahun,-id'), $def['sortable']);

        $offset = ($page - 1) * $perPage;
        $rows   = $builder->limit($perPage, $offset)->get()->getResultArray();
        $rows   = array_map(fn (array $r): array => $this->normalizeParentRow($r), $rows);

        if ($includeDetails && $rows !== []) {
            $rows = $this->attachDetails($rows, $searchQ);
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
     * Fetch a single resource item by ID strictly scoped to its report slug.
     *
     * @return array<string, mixed>|null
     */
    public function getResourceById(string $slug, int $id, bool $includeDetails = true): ?array
    {
        if ($this->catalog->findBySlug($slug) === null) {
            return null;
        }

        $row = $this->db->table('laporan_tahun')
            ->select('id, jenis_laporan, tahun, created_at, updated_at')
            ->where('jenis_laporan', $slug)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! is_array($row)) {
            return null;
        }

        $item = $this->normalizeParentRow($row);
        if ($includeDetails) {
            $attached = $this->attachDetails([$item], '');
            $item     = $attached[0];
        }

        return $item;
    }

    /**
     * Backward-compatible flat export for GET /api?kode=...&tahun=...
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
        $builder = $this->db->table('laporan_tahun AS p')
            ->select('p.id AS parent_id, p.jenis_laporan, p.tahun, d.id, d.id_laporan_tahun, d.nama, d.laporan, d.created_at, d.updated_at')
            ->join('laporan_dokumen AS d', 'd.id_laporan_tahun = p.id', 'inner')
            ->where('p.jenis_laporan', $def['slug']);

        if ($tahun !== null && trim($tahun) !== '') {
            $builder->where('p.tahun', (int) $tahun);
        }

        $rows = $builder->orderBy('p.tahun', 'DESC')->orderBy('d.id', 'ASC')->limit($maxRows)->get()->getResultArray();
        foreach ($rows as &$r) {
            $r['parent_id']        = (int) $r['parent_id'];
            $r['tahun']            = (int) $r['tahun'];
            $r['id']               = (int) $r['id'];
            $r['id_laporan_tahun'] = (int) $r['id_laporan_tahun'];
            $r['laporan']          = safe_external_url((string) $r['laporan']);
        }
        unset($r);

        return $rows;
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
            $builder->orderBy('tahun', 'DESC')->orderBy('id', 'DESC');
        }
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function normalizeParentRow(array $row): array
    {
        $row['id']    = (int) $row['id'];
        $row['tahun'] = (int) $row['tahun'];

        return $row;
    }

    /**
     * @param list<array<string, mixed>> $parents
     * @return list<array<string, mixed>>
     */
    private function attachDetails(array $parents, string $searchQ): array
    {
        $ids     = array_map(static fn (array $p): int => (int) $p['id'], $parents);
        $builder = $this->db->table('laporan_dokumen')
            ->select('id, id_laporan_tahun, nama, laporan, created_at, updated_at')
            ->whereIn('id_laporan_tahun', $ids);

        if ($searchQ !== '' && ! ctype_digit($searchQ)) {
            $builder->like('nama', $searchQ);
        }

        $detailRows = $builder->orderBy('id', 'ASC')->get()->getResultArray();
        $grouped    = [];
        foreach ($detailRows as $d) {
            $d['id']               = (int) $d['id'];
            $d['id_laporan_tahun'] = (int) $d['id_laporan_tahun'];
            $d['laporan']          = safe_external_url((string) $d['laporan']);
            $grouped[$d['id_laporan_tahun']][] = $d;
        }

        foreach ($parents as &$parent) {
            $parent['details'] = $grouped[(int) $parent['id']] ?? [];
        }
        unset($parent);

        return $parents;
    }
}
