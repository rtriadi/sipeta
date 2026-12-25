<?php

namespace App\Models;

use CodeIgniter\Model;

class CalkDetailModel extends Model
{
    protected $table = 'calk_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_calk', 'dipa', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_calk)
    {
        return $this->db->table('calk_detail')
            ->where('id_calk', $id_calk)
            ->get()
            ->getResultArray();
    }
}
