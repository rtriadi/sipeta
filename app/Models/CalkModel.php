<?php

namespace App\Models;

class CalkModel extends BaseDataTableModel
{
    protected $table         = 'calk';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('calk_detail')->where('id_calk', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun, ?string $dipa = null): array
    {
        $builder = $this->db->table('calk_detail AS d')
            ->select('d.id, d.id_calk, p.tahun, d.dipa, d.laporan, d.created_at, d.updated_at')
            ->join('calk AS p', 'p.id = d.id_calk', 'inner')
            ->where('p.tahun', $tahun);

        if ($dipa !== null && trim($dipa) !== '') {
            $builder->where('d.dipa', trim($dipa));
        }

        return $builder->orderBy('d.dipa', 'ASC')->get()->getResultArray();
    }
}
