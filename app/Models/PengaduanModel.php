<?php

namespace App\Models;

class PengaduanModel extends BaseDataTableModel
{
    protected $table         = 'pengaduan';
    protected $allowedFields = [
        'bulan', 'tahun', 'jumlah_pengaduan',
        'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket',
    ];
    protected array $dtSearchable   = ['bulan', 'tahun', 'ket'];
    protected array $dtOrderable    = [null, 'bulan', 'tahun', 'jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    /** @return list<array<string, mixed>> */
    public function findByYearAndMonth(int $tahun, ?string $bulan = null): array
    {
        $builder = $this->where('tahun', (string) $tahun);
        if ($bulan !== null && trim($bulan) !== '') {
            $builder->where('bulan', trim($bulan));
        }

        return $builder->orderBy('id', 'ASC')->findAll();
    }
}
