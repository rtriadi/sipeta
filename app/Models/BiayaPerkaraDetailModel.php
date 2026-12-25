<?php

namespace App\Models;

use CodeIgniter\Model;

class BiayaPerkaraDetailModel extends Model
{
    protected $table         = 'biaya_perkara_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['id_biaya_perkara', 'bulan', 'laporan'];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_biaya_perkara', $parentId)->orderBy('id', 'ASC')->findAll();
    }

    public function existsMonth(int $parentId, string $bulan, ?int $excludeId = null): bool
    {
        $b = $this->where('id_biaya_perkara', $parentId)->where('bulan', $bulan);
        if ($excludeId !== null && $excludeId > 0) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }
}
