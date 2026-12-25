<?php

namespace App\Models;

use CodeIgniter\Model;

class BiayaPerkaraDetailModel extends Model
{
    protected $table = 'biaya_perkara_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_biaya_perkara', 'bulan', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_biaya_perkara)
    {
        return $this->db->table('biaya_perkara_detail')
            ->where('id_biaya_perkara', $id_biaya_perkara)
            ->get()
            ->getResultArray();
    }
}
