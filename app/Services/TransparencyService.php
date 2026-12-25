<?php

namespace App\Services;

use App\Models\RealisasiAnggaranModel;
use App\Models\RealisasiPnbpModel;
use Config\ReportCatalog;

/**
 * Serves public transparency data across Home and embeddable Informasi pages
 * with lazy database access, eager-loaded details, and available-year discovery.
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
        $def = $this->catalog->findBySlug($slug);
        if ($def === null) {
            return [];
        }

        $rows = $this->db->table($def['table'])
            ->select('tahun')
            ->distinct()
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
     * Get summary counts and available years for all 16 reports (used to enrich Guest Portal cards).
     *
     * @return array<string, array{total: int, years: list<int>, latest_year: int|null}>
     */
    public function getCatalogStats(): array
    {
        $stats = [];
        foreach ($this->catalog->reports as $slug => $def) {
            $years = $this->getAvailableYears($slug);
            $count = $def['detail_table'] !== null
                ? (int) $this->db->table($def['detail_table'])->countAllResults()
                : (int) $this->db->table($def['table'])->countAllResults();

            $stats[$slug] = [
                'total'       => $count,
                'years'       => $years,
                'latest_year' => $years[0] ?? null,
            ];
        }

        return $stats;
    }

    /**
     * Query a transparency dataset for public display with accurate eager-loaded details.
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

        $bulanClean    = $bulan !== null && trim($bulan) !== '' ? trim($bulan) : null;
        $semesterClean = $semester !== null && trim($semester) !== '' ? trim($semester) : null;

        $items = [];
        if ($slug === 'realisasi-anggaran') {
            $items = (new RealisasiAnggaranModel())->findWithDetailsByPeriod($tahun, $bulanClean);
        } elseif ($slug === 'realisasi-pnbp') {
            $items = (new RealisasiPnbpModel())->findWithDetailsByPeriod($tahun, $semesterClean);
        } elseif ($def['detail_table'] !== null) {
            $fk     = $def['detail_fk'];
            $select = implode(', ', array_map(static fn (string $c): string => 'd.' . $c, $def['detail_fields'])) . ', p.tahun';

            $builder = $this->db->table($def['detail_table'] . ' AS d')
                ->select($select)
                ->join($def['table'] . ' AS p', "p.id = d.{$fk}", 'inner')
                ->where('p.tahun', $tahun);

            if ($bulanClean !== null && in_array('bulan', $def['detail_fields'], true)) {
                $builder->where('d.bulan', $bulanClean);
            }

            if (in_array('dipa', $def['detail_fields'], true)) {
                $builder->orderBy('d.dipa', 'ASC');
            }
            $builder->orderBy('d.id', 'ASC');
            $items = $builder->get()->getResultArray();
        } else {
            $builder = $this->db->table($def['table'])->where('tahun', $tahun);
            if ($bulanClean !== null && in_array('bulan', $def['fields'], true)) {
                $builder->where('bulan', $bulanClean);
            }
            if ($semesterClean !== null && in_array('semester', $def['fields'], true)) {
                $builder->where('semester', $semesterClean);
            }
            $items = $builder->orderBy('id', 'ASC')->get()->getResultArray();
        }

        return [
            'definition'      => $def,
            'tahun'           => $tahun,
            'bulan'           => $bulanClean,
            'semester'        => $semesterClean,
            'available_years' => $availableYears,
            'items'           => $items,
        ];
    }
}
