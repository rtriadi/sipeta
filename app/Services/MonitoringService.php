<?php

namespace App\Services;

use Config\ReportCatalog;

/**
 * Computes accurate report upload completeness for a given year across all 16 unified reports.
 * A report is `uploaded` only when its year exists AND has at least one document link in `laporan_dokumen`.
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
        $rows = $this->db->table('laporan_tahun AS t')
            ->select('t.jenis_laporan, t.id AS year_id, COUNT(d.id) AS doc_count, MAX(COALESCE(d.updated_at, d.created_at, t.updated_at, t.created_at)) AS last_update')
            ->join('laporan_dokumen AS d', 'd.id_laporan_tahun = t.id', 'left')
            ->where('t.tahun', $tahun)
            ->groupBy('t.id')
            ->get()
            ->getResultArray();

        $bySlug = [];
        foreach ($rows as $row) {
            $bySlug[(string) $row['jenis_laporan']] = [
                'year_id'     => (int) $row['year_id'],
                'doc_count'   => (int) ($row['doc_count'] ?? 0),
                'last_update' => $row['last_update'] ?? null,
            ];
        }

        $modules  = [];
        $uploaded = 0;

        foreach ($this->catalog->reports as $slug => $def) {
            $entry      = $bySlug[$slug] ?? null;
            $hasYear    = $entry !== null;
            $docCount   = $entry['doc_count'] ?? 0;
            $lastUpdate = $entry['last_update'] ?? null;

            $isUploaded = $docCount > 0;
            $status     = $docCount > 0 ? 'uploaded' : ($hasYear ? 'incomplete' : 'missing');

            if ($isUploaded) {
                $uploaded++;
            }

            $adminUrl = $hasYear
                ? base_url($def['admin_route'] . '/detail/' . $entry['year_id'])
                : base_url($def['admin_route']);

            $modules[] = [
                'slug'         => $slug,
                'title'        => $def['title'],
                'full_title'   => $def['full_title'],
                'category'     => $def['category_lbl'],
                'period_type'  => 'year',
                'status'       => $status,
                'is_uploaded'  => $isUploaded,
                'record_count' => $docCount,
                'last_update'  => $lastUpdate,
                'admin_url'    => $adminUrl,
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
