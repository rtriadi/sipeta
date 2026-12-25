<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiPublikDetailModel extends Model
{
    protected $table         = 'informasi_publik_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['id_informasi_publik', 'bulan', 'laporan'];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_informasi_publik', $parentId)->orderBy('id', 'ASC')->findAll();
    }

    public function existsMonth(int $parentId, string $bulan, ?int $excludeId = null): bool
    {
        $b = $this->where('id_informasi_publik', $parentId)->where('bulan', $bulan);
        if ($excludeId !== null && $excludeId > 0) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }
}
