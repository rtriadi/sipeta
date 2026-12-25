<?php

namespace App\Models;

class TahunanModel extends BaseDataTableModel
{
    protected $table         = 'tahunan';
    protected $allowedFields = ['tahun', 'nama', 'laporan'];
    protected array $dtSearchable   = ['tahun', 'nama'];
    protected array $dtOrderable    = [null, 'tahun', 'nama', 'laporan', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    /** @return list<array<string, mixed>> */
    public function findByYear(int $tahun): array
    {
        return $this->where('tahun', $tahun)->orderBy('id', 'ASC')->findAll();
    }
}
