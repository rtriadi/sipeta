<?php

namespace App\Services;

use Config\ReportCatalog;

/**
 * Computes accurate report upload completeness for a given year.
 * Fixes legacy bugs: WHERE bulan/semester IS NULL on realisasi_anggaran/pnbp
 * and falsely marking parent rows with 0 details as uploaded.
 */
class MonitoringService
{
    private ReportCatalog $catalog;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->catalog = config(ReportCatalog::class);
        $this->db      = \Config\Database::connect();
    }

    /**
     * @return array{
     *     tahun: int,
     *     total_modules: int,
     *     uploaded_modules: int,
     *     missing_modules: int,
     *     completion_percent: float,
     *     modules: list<array<string, mixed>>
     * }
     */
    public function getCompleteness(int $tahun): array
    {
        $modules  = [];
        $uploaded = 0;

        foreach ($this->catalog->reports as $slug => $def) {
            $table       = $def['table'];
            $detailTable = $def['detail_table'];
            $detailFk    = $def['detail_fk'];

            if ($detailTable !== null && $detailFk !== null) {
                $parentRows = $this->db->table($table)
                    ->select('id, updated_at, created_at')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResultArray();

                $parentCount = count($parentRows);
                $detailCount = 0;
                $lastUpdate  = null;

                if ($parentCount > 0) {
                    $parentIds   = array_map(static fn (array $r): int => (int) $r['id'], $parentRows);
                    $detailStats = $this->db->table($detailTable)
                        ->select('COUNT(id) AS total, MAX(COALESCE(updated_at, created_at)) AS last_update')
                        ->whereIn($detailFk, $parentIds)
                        ->get()
                        ->getRowArray();

                    $detailCount = (int) ($detailStats['total'] ?? 0);
                    $lastUpdate  = $detailStats['last_update'] ?? null;
                }

                $isUploaded = $detailCount > 0;
                $status     = $detailCount > 0 ? 'uploaded' : ($parentCount > 0 ? 'incomplete' : 'missing');
                $count      = $detailCount;
            } else {
                $rowStats = $this->db->table($table)
                    ->select('COUNT(id) AS total, MAX(COALESCE(updated_at, created_at)) AS last_update')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getRowArray();

                $count      = (int) ($rowStats['total'] ?? 0);
                $lastUpdate = $rowStats['last_update'] ?? null;
                $isUploaded = $count > 0;
                $status     = $isUploaded ? 'uploaded' : 'missing';
            }

            if ($isUploaded) {
                $uploaded++;
            }

            $modules[] = [
                'slug'         => $slug,
                'title'        => $def['title'],
                'full_title'   => $def['full_title'],
                'category'     => $def['category_lbl'],
                'period_type'  => $def['period_type'],
                'status'       => $status,
                'is_uploaded'  => $isUploaded,
                'record_count' => $count,
                'last_update'  => $lastUpdate,
                'admin_url'    => base_url($def['admin_route']),
            ];
        }

        $total = count($modules);

        return [
            'tahun'              => $tahun,
            'total_modules'      => $total,
            'uploaded_modules'   => $uploaded,
            'missing_modules'    => $total - $uploaded,
            'completion_percent' => $total > 0 ? round(($uploaded / $total) * 100, 1) : 0.0,
            'modules'            => $modules,
        ];
    }
}
