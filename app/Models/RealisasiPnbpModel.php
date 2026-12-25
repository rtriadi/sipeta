<?php

namespace App\Models;

class RealisasiPnbpModel extends BaseDataTableModel
{
    protected $table         = 'realisasi_pnbp';
    protected $allowedFields = ['semester', 'tahun'];
    protected array $dtSearchable   = ['semester', 'tahun'];
    protected array $dtOrderable    = [null, 'semester', 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'semester' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('realisasi_pnbp_detail')->where('id_realisasi_pnbp', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Eager-load headers + details + totals (eliminates N+1 queries inside views).
     *
     * @return list<array<string, mixed>>
     */
    public function findWithDetailsByPeriod(int $tahun, ?string $semester = null): array
    {
        $builder = $this->where('tahun', $tahun);
        if ($semester !== null && trim($semester) !== '') {
            $builder->where('semester', trim($semester));
        }
        $parents = $builder->orderBy('semester', 'ASC')->findAll();
        if ($parents === []) {
            return [];
        }

        $ids     = array_map(static fn (array $p): int => (int) $p['id'], $parents);
        $details = $this->db->table('realisasi_pnbp_detail')
            ->whereIn('id_realisasi_pnbp', $ids)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $grouped = [];
        foreach ($details as $row) {
            $grouped[(int) $row['id_realisasi_pnbp']][] = $row;
        }

        foreach ($parents as &$parent) {
            $rows              = $grouped[(int) $parent['id']] ?? [];
            $parent['details'] = $rows;
            $parent['summary'] = self::computeSummary($rows);
        }
        unset($parent);

        return $parents;
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return array<string, float>
     */
    public static function computeSummary(array $rows): array
    {
        $umum       = 0.0;
        $fungsional = 0.0;
        $jumlah     = 0.0;

        foreach ($rows as $r) {
            $umum       += parse_id_number($r['umum'] ?? 0);
            $fungsional += parse_id_number($r['fungsional'] ?? 0);
            $jumlah     += parse_id_number($r['jumlah'] ?? 0);
        }

        return [
            'umum'       => $umum,
            'fungsional' => $fungsional,
            'jumlah'     => $jumlah,
        ];
    }
}
