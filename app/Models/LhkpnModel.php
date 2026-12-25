<?php

namespace App\Models;

class LhkpnModel extends BaseDataTableModel
{
    protected $table         = 'lhkpn';
    protected $allowedFields = ['tahun'];
    protected array $dtSearchable   = ['tahun'];
    protected array $dtOrderable    = [null, 'tahun', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    public function deleteWithDetails(int $id): bool
    {
        $this->db->transStart();
        $this->db->table('lhkpn_detail')->where('id_lhkpn', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /** @return list<array<string, mixed>> */
    public function findDetailsByYear(int $tahun): array
    {
        return $this->db->table('lhkpn_detail AS d')
            ->select('d.id, d.id_lhkpn, p.tahun, d.nama, d.jabatan, d.laporan, d.created_at, d.updated_at')
            ->join('lhkpn AS p', 'p.id = d.id_lhkpn', 'inner')
            ->where('p.tahun', $tahun)
            ->orderBy('d.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
