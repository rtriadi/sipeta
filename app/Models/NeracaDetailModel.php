<?php

namespace App\Models;

use CodeIgniter\Model;

class NeracaDetailModel extends Model
{
    protected $table         = 'neraca_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['id_neraca', 'dipa', 'bulan', 'laporan'];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_neraca', $parentId)->orderBy('dipa', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    public function existsDipaMonth(int $parentId, string $dipa, string $bulan, ?int $excludeId = null): bool
    {
        $b = $this->where('id_neraca', $parentId)->where('dipa', $dipa)->where('bulan', $bulan);
        if ($excludeId !== null && $excludeId > 0) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }
}
