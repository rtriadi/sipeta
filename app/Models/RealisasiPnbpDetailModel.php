<?php

namespace App\Models;

use CodeIgniter\Model;

class RealisasiPnbpDetailModel extends Model
{
    protected $table         = 'realisasi_pnbp_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'id_realisasi_pnbp', 'map', 'uraian_jenis_pnbp', 'umum', 'fungsional', 'jumlah',
    ];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_realisasi_pnbp', $parentId)->orderBy('id', 'ASC')->findAll();
    }
}
