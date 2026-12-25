<?php

namespace App\Models;

use CodeIgniter\Model;

class RealisasiPnbpDetailModel extends Model
{
    protected $table = 'realisasi_pnbp_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_realisasi_pnbp', 'map', 'uraian_jenis_pnbp', 'umum', 'fungsional', 'jumlah'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_realisasi_pnbp)
    {
        return $this->db->table('realisasi_pnbp_detail')
            ->where('id_realisasi_pnbp', $id_realisasi_pnbp)
            ->get()
            ->getResultArray();
    }
}
