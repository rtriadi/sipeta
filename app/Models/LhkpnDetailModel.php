<?php

namespace App\Models;

use CodeIgniter\Model;

class LhkpnDetailModel extends Model
{
    protected $table         = 'lhkpn_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['id_lhkpn', 'nama', 'jabatan', 'laporan'];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_lhkpn', $parentId)->orderBy('id', 'ASC')->findAll();
    }
}
