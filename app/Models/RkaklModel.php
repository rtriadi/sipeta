<?php

namespace App\Models;

class RkaklModel extends BaseDataTableModel
{
    protected $table         = 'rkakl';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('rkakl_detail')->where('id_rkakl', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun, ?string $dipa = null): array
    {
        $builder = $this->db->table('rkakl_detail AS d')
            ->select('d.id, d.id_rkakl, p.tahun, d.dipa, d.laporan, d.created_at, d.updated_at')
            ->join('rkakl AS p', 'p.id = d.id_rkakl', 'inner')
            ->where('p.tahun', $tahun);

        if ($dipa !== null && trim($dipa) !== '') {
            $builder->where('d.dipa', trim($dipa));
        }

        return $builder->orderBy('d.dipa', 'ASC')->get()->getResultArray();
    }
}
