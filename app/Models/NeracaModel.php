<?php

namespace App\Models;

class NeracaModel extends BaseDataTableModel
{
    protected $table         = 'neraca';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('neraca_detail')->where('id_neraca', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun, ?string $dipa = null, ?string $bulan = null): array
    {
        $builder = $this->db->table('neraca_detail AS d')
            ->select('d.id, d.id_neraca, p.tahun, d.dipa, d.bulan, d.laporan, d.created_at, d.updated_at')
            ->join('neraca AS p', 'p.id = d.id_neraca', 'inner')
            ->where('p.tahun', $tahun);

        if ($dipa !== null && trim($dipa) !== '') {
            $builder->where('d.dipa', trim($dipa));
        }
        if ($bulan !== null && trim($bulan) !== '') {
            $builder->where('d.bulan', trim($bulan));
        }

        return $builder->orderBy('d.dipa', 'ASC')->orderBy('d.id', 'ASC')->get()->getResultArray();
    }
}
