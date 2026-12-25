<?php

namespace App\Services;

use Config\ReportCatalog;

/**
 * Serves public transparency data across Home and embeddable Informasi pages
 * from the unified `laporan_tahun` and `laporan_dokumen` tables.
 */
class TransparencyService
{
    private ReportCatalog $catalog;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->catalog = config(ReportCatalog::class);
        $this->db      = \Config\Database::connect();
    }

    /**
     * Get available distinct years for a report slug in descending order.
     *
     * @return list<int>
     */
    public function getAvailableYears(string $slug): array
    {
        if ($this->catalog->findBySlug($slug) === null) {
            return [];
        }

        $rows = $this->db->table('laporan_tahun')
            ->select('tahun')
            ->where('jenis_laporan', $slug)
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();

        $years = [];
        foreach ($rows as $row) {
            $y = (int) ($row['tahun'] ?? 0);
            if ($y > 0) {
                $years[] = $y;
            }
        }

        return $years;
    }

    /**
     * Get summary document counts and available years for all 16 reports in two lightweight queries.
     *
     * @return array<string, array{total: int, years: list<int>, latest_year: int|null}>
     */
    public function getCatalogStats(): array
    {
        $stats = [];
        foreach (array_keys($this->catalog->reports) as $slug) {
            $stats[$slug] = [
                'total'       => 0,
                'years'       => [],
                'latest_year' => null,
            ];
        }

        $yearRows = $this->db->table('laporan_tahun')
            ->select('jenis_laporan, tahun')
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($yearRows as $row) {
            $slug = (string) ($row['jenis_laporan'] ?? '');
            $yr   = (int) ($row['tahun'] ?? 0);
            if ($yr > 0 && isset($stats[$slug])) {
                $stats[$slug]['years'][] = $yr;
                if ($stats[$slug]['latest_year'] === null) {
                    $stats[$slug]['latest_year'] = $yr;
                }
            }
        }

        $countRows = $this->db->table('laporan_tahun AS t')
            ->select('t.jenis_laporan, COUNT(d.id) AS total')
            ->join('laporan_dokumen AS d', 'd.id_laporan_tahun = t.id', 'inner')
            ->groupBy('t.jenis_laporan')
            ->get()
            ->getResultArray();

        foreach ($countRows as $row) {
            $slug = (string) ($row['jenis_laporan'] ?? '');
            if (isset($stats[$slug])) {
                $stats[$slug]['total'] = (int) ($row['total'] ?? 0);
            }
        }

        return $stats;
    }

    /**
     * Query a transparency dataset for public display (Year -> List of Document Name + Link).
     *
     * @return array<string, mixed>|null
     */
    public function searchReport(string $slug, ?int $tahun = null, ?string $bulan = null, ?string $semester = null): ?array
    {
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return null;
        }

        $availableYears = $this->getAvailableYears($slug);
        if ($tahun === null || $tahun < 2000 || $tahun > 2100) {
            $tahun = $availableYears[0] ?? (int) date('Y');
        }

        $items = $this->db->table('laporan_dokumen AS d')
            ->select('d.id, d.id_laporan_tahun, d.nama, d.laporan, d.created_at, d.updated_at, t.tahun')
            ->join('laporan_tahun AS t', 't.id = d.id_laporan_tahun', 'inner')
            ->where('t.jenis_laporan', $slug)
            ->where('t.tahun', $tahun)
            ->orderBy('d.id', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'definition'      => $def,
            'tahun'           => $tahun,
            'bulan'           => null,
            'semester'        => null,
            'available_years' => $availableYears,
            'items'           => $items,
        ];
    }
}
