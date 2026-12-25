<?php

namespace App\Models;

class BiayaPerkaraModel extends BaseDataTableModel
{
    protected $table         = 'biaya_perkara';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('biaya_perkara_detail')->where('id_biaya_perkara', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function hasMonthDetailForYear(int $tahun, string $bulan): bool
    {
        return $this->db->table('biaya_perkara')
            ->join('biaya_perkara_detail', 'biaya_perkara_detail.id_biaya_perkara = biaya_perkara.id', 'inner')
            ->where('biaya_perkara.tahun', $tahun)
            ->where('biaya_perkara_detail.bulan', $bulan)
            ->countAllResults() > 0;
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun, ?string $bulan = null): array
    {
        $builder = $this->db->table('biaya_perkara_detail AS d')
            ->select('d.id, d.id_biaya_perkara, p.tahun, d.bulan, d.laporan, d.created_at, d.updated_at')
            ->join('biaya_perkara AS p', 'p.id = d.id_biaya_perkara', 'inner')
            ->where('p.tahun', $tahun);

        if ($bulan !== null && trim($bulan) !== '') {
            $builder->where('d.bulan', trim($bulan));
        }

        return $builder->orderBy('d.id', 'ASC')->get()->getResultArray();
    }
}
