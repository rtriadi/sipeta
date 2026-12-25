<?php

namespace App\Models;

use CodeIgniter\Model;

class LhkpnDetailModel extends Model
{
    protected $table = 'lhkpn_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_lhkpn', 'nama', 'jabatan', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_lhkpn)
    {
        return $this->db->table('lhkpn_detail')
            ->where('id_lhkpn', $id_lhkpn)
            ->get()
            ->getResultArray();
    }
}
