<?php

namespace App\Models;

use CodeIgniter\Model;

class RealisasiAnggaranDetailModel extends Model
{
    protected $table = 'realisasi_anggaran_detail';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_realisasi_anggaran', 'uraian_belanja', 'pagu_dipa', 'realisasi_sd_bulan_lalu_rp', 'realisasi_sd_bulan_lalu_persen', 'realisasi_bulan_ini_rp', 'realisasi_bulan_ini_persen', 'realisasi_sd_bulan_ini_rp', 'realisasi_sd_bulan_ini_persen', 'sisa_dana_sd_bulan_ini_rp', 'sisa_dana_sd_bulan_ini_persen'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function get($id_realisasi_anggaran)
    {
        return $this->db->table('realisasi_anggaran_detail')
       ->where('id_realisasi_anggaran', $id_realisasi_anggaran)
       ->get()
       ->getResultArray();
    }
}
