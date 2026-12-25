<?php

namespace App\Models;

use CodeIgniter\Model;

class RkaklDetailModel extends Model
{
    protected $table         = 'rkakl_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['id_rkakl', 'dipa', 'laporan'];

    /** @return list<array<string, mixed>> */
    public function findByParent(int $parentId): array
    {
        return $this->where('id_rkakl', $parentId)->orderBy('dipa', 'ASC')->findAll();
    }

    public function existsDipa(int $parentId, string $dipa, ?int $excludeId = null): bool
    {
        $b = $this->where('id_rkakl', $parentId)->where('dipa', $dipa);
        if ($excludeId !== null && $excludeId > 0) {
            $b->where('id !=', $excludeId);
        }

        return $b->countAllResults() > 0;
    }
}
