<?php

namespace App\Models;

class KeuanganPerkaraModel extends BaseDataTableModel
{
    protected $table         = 'keuangan_perkara';
    protected $allowedFields = [
        'bulan', 'tahun', 'saldo_awal', 'penerimaan', 'biaya_proses_atk_pemberkasan',
        'biaya_panggilan', 'biaya_penerjemah', 'biaya_pemberitahuan', 'biaya_sita',
        'biaya_pemeriksaan_setempat', 'biaya_sumpah', 'biaya_saksi_ahli', 'biaya_pengiriman',
        'materai', 'pnbp_biaya_pendaftaran', 'redaksi', 'pnbp_lain_lain',
        'pengembalian_sisa_panjar', 'biaya_lain_lain', 'saldo_akhir', 'jumlah',
    ];
    protected array $dtSearchable   = ['bulan', 'tahun'];
    protected array $dtOrderable    = [null, 'bulan', 'tahun', 'saldo_awal', 'penerimaan', 'saldo_akhir', null];
    protected array $dtDefaultOrder = ['tahun' => 'DESC', 'id' => 'DESC'];

    /**
     * Upsert row by (bulan, tahun) fixing the legacy bug where checkAlreadyExist()
     * iterated a MySQLi Result object and NEVER executed insert().
     *
     * @param array<string, mixed> $data
     * @return 'inserted'|'updated'
     */
    public function upsertByPeriod(array $data): string
    {
        $existing = $this->where('bulan', (string) $data['bulan'])
            ->where('tahun', (string) $data['tahun'])
            ->first();

        if ($existing !== null) {
            $this->update((int) $existing['id'], $data);

            return 'updated';
        }

        $this->insert($data);

        return 'inserted';
    }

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
