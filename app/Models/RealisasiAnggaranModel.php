<?php

namespace App\Models;

class RealisasiAnggaranModel extends BaseDataTableModel
{
    protected $table         = 'realisasi_anggaran';
    protected $allowedFields = ['bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi'];
    protected array $dtSearchable   = ['bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi'];
    protected array $dtOrderable    = [null, 'bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('realisasi_anggaran_detail')->where('id_realisasi_anggaran', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Eager-load headers + detail rows + accurate weighted totals (eliminates N+1 queries inside views).
     *
     * @return list<array<string, mixed>>
     */
    public function findWithDetailsByPeriod(int $tahun, ?string $bulan = null): array
    {
        $builder = $this->where('tahun', (string) $tahun);
        if ($bulan !== null && trim($bulan) !== '') {
            $builder->where('bulan', trim($bulan));
        }
        $parents = $builder->orderBy('id', 'ASC')->findAll();
        if ($parents === []) {
            return [];
        }

        $ids     = array_map(static fn (array $p): int => (int) $p['id'], $parents);
        $details = $this->db->table('realisasi_anggaran_detail')
            ->whereIn('id_realisasi_anggaran', $ids)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $grouped = [];
        foreach ($details as $row) {
            $grouped[(int) $row['id_realisasi_anggaran']][] = $row;
        }

        foreach ($parents as &$parent) {
            $rows               = $grouped[(int) $parent['id']] ?? [];
            $parent['details']  = $rows;
            $parent['summary']  = self::computeSummary($rows);
        }
        unset($parent);

        return $parents;
    }

    /**
     * Calculate accurate totals & weighted percentages (fixing the legacy arithmetic-mean bug).
     *
     * @param list<array<string, mixed>> $rows
     * @return array<string, float>
     */
    public static function computeSummary(array $rows): array
    {
        $pagu         = 0.0;
        $sdBulanLalu  = 0.0;
        $bulanIni     = 0.0;
        $sdBulanIni   = 0.0;
        $sisaDana     = 0.0;

        foreach ($rows as $r) {
            $pagu        += parse_id_number($r['pagu_dipa'] ?? 0);
            $sdBulanLalu += parse_id_number($r['realisasi_sd_bulan_lalu_rp'] ?? 0);
            $bulanIni    += parse_id_number($r['realisasi_bulan_ini_rp'] ?? 0);
            $sdBulanIni  += parse_id_number($r['realisasi_sd_bulan_ini_rp'] ?? 0);
            $sisaDana    += parse_id_number($r['sisa_dana_sd_bulan_ini_rp'] ?? 0);
        }

        return [
            'pagu_dipa'                      => $pagu,
            'realisasi_sd_bulan_lalu_rp'     => $sdBulanLalu,
            'realisasi_sd_bulan_lalu_persen' => $pagu > 0 ? round(($sdBulanLalu / $pagu) * 100, 2) : 0.0,
            'realisasi_bulan_ini_rp'         => $bulanIni,
            'realisasi_bulan_ini_persen'     => $pagu > 0 ? round(($bulanIni / $pagu) * 100, 2) : 0.0,
            'realisasi_sd_bulan_ini_rp'      => $sdBulanIni,
            'realisasi_sd_bulan_ini_persen'  => $pagu > 0 ? round(($sdBulanIni / $pagu) * 100, 2) : 0.0,
            'sisa_dana_sd_bulan_ini_rp'      => $sisaDana,
            'sisa_dana_sd_bulan_ini_persen'  => $pagu > 0 ? round(($sisaDana / $pagu) * 100, 2) : 0.0,
        ];
    }
}
