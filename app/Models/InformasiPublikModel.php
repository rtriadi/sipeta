<?php

namespace App\Models;

class InformasiPublikModel extends BaseDataTableModel
{
    protected $table         = 'informasi_publik';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('informasi_publik_detail')->where('id_informasi_publik', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function hasMonthDetailForYear(int $tahun, string $bulan): bool
    {
        return $this->db->table('informasi_publik')
            ->join('informasi_publik_detail', 'informasi_publik_detail.id_informasi_publik = informasi_publik.id', 'inner')
            ->where('informasi_publik.tahun', $tahun)
            ->where('informasi_publik_detail.bulan', $bulan)
            ->countAllResults() > 0;
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun, ?string $bulan = null): array
    {
        $builder = $this->db->table('informasi_publik_detail AS d')
            ->select('d.id, d.id_informasi_publik, p.tahun, d.bulan, d.laporan, d.created_at, d.updated_at')
            ->join('informasi_publik AS p', 'p.id = d.id_informasi_publik', 'inner')
            ->where('p.tahun', $tahun);

        if ($bulan !== null && trim($bulan) !== '') {
            $builder->where('d.bulan', trim($bulan));
        }

        return $builder->orderBy('d.id', 'ASC')->get()->getResultArray();
    }
}
