<?php

namespace App\Models;

class KeuanganModel extends BaseDataTableModel
{
    protected $table         = 'keuangan';
    protected $allowedFields = ['semester', 'tahun', 'laporan'];
    protected array $dtSearchable   = ['semester', 'tahun'];
    protected array $dtOrderable    = [null, 'semester', 'tahun', 'laporan', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'semester' => 'DESC', 'id' => 'DESC'];

    /** @return list<array<string, mixed>> */
    public function findBySemesterAndYear(?string $semester, int $tahun): array
    {
        $builder = $this->where('tahun', $tahun);
        if ($semester !== null && trim($semester) !== '') {
            $builder->where('semester', trim($semester));
        }

        return $builder->orderBy('semester', 'ASC')->findAll();
    }
}
