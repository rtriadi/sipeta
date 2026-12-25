<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiPublikDetailModel extends Model
{
    protected $table = 'informasi_publik_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_informasi_publik', 'bulan', 'laporan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_informasi_publik)
    {
        return $this->db->table('informasi_publik_detail')
            ->where('id_informasi_publik', $id_informasi_publik)
            ->get()
            ->getResultArray();
    }
}
