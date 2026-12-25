<?php

namespace App\Models;

use CodeIgniter\Model;

class DipaDetailModel extends Model
{
    protected $table = 'dipa_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_dipa', 'dipa', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_dipa)
    {
        return $this->db->table('dipa_detail')
            ->where('id_dipa', $id_dipa)
            ->get()
            ->getResultArray();
    }
}
