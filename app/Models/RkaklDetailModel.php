<?php

namespace App\Models;

use CodeIgniter\Model;

class RkaklDetailModel extends Model
{
    protected $table = 'rkakl_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_rkakl', 'dipa', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_rkakl)
    {
        return $this->db->table('rkakl_detail')
            ->where('id_rkakl', $id_rkakl)
            ->get()
            ->getResultArray();
    }
}
