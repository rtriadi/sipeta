<?php

namespace App\Models;

use CodeIgniter\Model;

class KeuanganPerkaraModel extends Model
{
    protected $table = 'keuangan_perkara';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['bulan', 'tahun', 'saldo_awal', 'penerimaan', 'biaya_proses_atk_pemberkasan', 'biaya_panggilan', 'biaya_penerjemah', 'biaya_pemberitahuan', 'biaya_sita', 'biaya_pemeriksaan_setempat', 'biaya_sumpah', 'biaya_saksi_ahli', 'biaya_pengiriman', 'materai', 'pnbp_biaya_pendaftaran', 'redaksi', 'pnbp_lain_lain', 'pengembalian_sisa_panjar', 'biaya_lain_lain', 'saldo_akhir', 'jumlah'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function cariData($bulan, $tahun)
    {
        return $this->where(['bulan' => $bulan, 'tahun' => $tahun])->get()->getResultArray();
    }

    public function checkAlreadyExist($bulan, $tahun)
    {
        return $this->where(['bulan' => $bulan, 'tahun' => $tahun])->get();
    }

    public function edit($data)
    {
        return $this->db->table('keuangan_perkara')
            ->set($data)
            ->where(['bulan' => $data['bulan'], 'tahun' => $data['tahun']])
            ->update();
    }
}
