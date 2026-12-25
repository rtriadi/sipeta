<?php

namespace App\Models;

use CodeIgniter\Model;

class NeracaDetailModel extends Model
{
    protected $table = 'neraca_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_neraca', 'dipa', 'bulan', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_neraca)
    {
        return $this->db->table('neraca_detail')
            ->where('id_neraca', $id_neraca)
            ->get()
            ->getResultArray();
    }
}
