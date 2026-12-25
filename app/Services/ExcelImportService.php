<?php

namespace App\Services;

use App\Models\KeuanganPerkaraModel;
use App\Models\RealisasiAnggaranDetailModel;
use App\Models\RealisasiPnbpDetailModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use RuntimeException;

/**
 * Hardened PhpSpreadsheet 5.x importer with read-data-only mode, formula neutralization,
 * strict path handling ($file->getTempName()), batch inserts, and DB transactions.
 */
class ExcelImportService
{
    /**
     * Load rows safely from an uploaded .xls/.xlsx file.
     *
     * @return list<list<mixed>>
     */
    private function readSheetRows(UploadedFile $file): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException('File unggahan tidak valid.');
        }

        $tempPath = $file->getTempName();
        if ($tempPath === '' || ! is_file($tempPath)) {
            throw new RuntimeException('File sementara tidak ditemukan di server.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['xls', 'xlsx'], true)) {
            throw new RuntimeException('Ekstensi file harus .xls atau .xlsx.');
        }

        $reader = IOFactory::createReaderForFile($tempPath);
        if (! ($reader instanceof Xls || $reader instanceof Xlsx)) {
            throw new RuntimeException('Isi file bukan dokumen Excel (.xls / .xlsx) yang sah.');
        }

        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($tempPath);

        try {
            $rows = $spreadsheet->getActiveSheet()->toArray(null, false, false, false);
        } finally {
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }

        return $rows;
    }

    /**
     * Import Keuangan Perkara Excel rows with proper upsert inside a DB transaction.
     *
     * @return array{inserted: int, updated: int, skipped: int}
     */
    public function importKeuanganPerkara(UploadedFile $file): array
    {
        $rows  = $this->readSheetRows($file);
        $model = new KeuanganPerkaraModel();
        $db    = \Config\Database::connect();

        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;

        $db->transStart();
        foreach ($rows as $index => $col) {
            if ($index === 0) {
                continue; // header row
            }

            $bulan = sanitize_spreadsheet_cell($col[0] ?? '');
            $tahun = sanitize_spreadsheet_cell($col[1] ?? '');

            if ($bulan === '' || $tahun === '') {
                $skipped++;
                continue;
            }

            $payload = [
                'bulan'                        => $bulan,
                'tahun'                        => $tahun,
                'saldo_awal'                   => sanitize_spreadsheet_cell($col[2] ?? '0', true),
                'penerimaan'                   => sanitize_spreadsheet_cell($col[3] ?? '0', true),
                'biaya_proses_atk_pemberkasan' => sanitize_spreadsheet_cell($col[4] ?? '0', true),
                'biaya_panggilan'              => sanitize_spreadsheet_cell($col[5] ?? '0', true),
                'biaya_penerjemah'             => sanitize_spreadsheet_cell($col[6] ?? '0', true),
                'biaya_pemberitahuan'          => sanitize_spreadsheet_cell($col[7] ?? '0', true),
                'biaya_sita'                   => sanitize_spreadsheet_cell($col[8] ?? '0', true),
                'biaya_pemeriksaan_setempat'   => sanitize_spreadsheet_cell($col[9] ?? '0', true),
                'biaya_sumpah'                 => sanitize_spreadsheet_cell($col[10] ?? '0', true),
                'biaya_saksi_ahli'             => sanitize_spreadsheet_cell($col[11] ?? '0', true),
                'biaya_pengiriman'             => sanitize_spreadsheet_cell($col[12] ?? '0', true),
                'materai'                      => sanitize_spreadsheet_cell($col[13] ?? '0', true),
                'pnbp_biaya_pendaftaran'       => sanitize_spreadsheet_cell($col[14] ?? '0', true),
                'redaksi'                      => sanitize_spreadsheet_cell($col[15] ?? '0', true),
                'pnbp_lain_lain'               => sanitize_spreadsheet_cell($col[16] ?? '0', true),
                'pengembalian_sisa_panjar'     => sanitize_spreadsheet_cell($col[17] ?? '0', true),
                'biaya_lain_lain'              => sanitize_spreadsheet_cell($col[18] ?? '0', true),
                'saldo_akhir'                  => sanitize_spreadsheet_cell($col[19] ?? '0', true),
                'jumlah'                       => sanitize_spreadsheet_cell($col[20] ?? '0', true),
            ];

            $action = $model->upsertByPeriod($payload);
            if ($action === 'inserted') {
                $inserted++;
            } else {
                $updated++;
            }
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            throw new RuntimeException('Gagal menyimpan data Keuangan Perkara ke database.');
        }

        return ['inserted' => $inserted, 'updated' => $updated, 'skipped' => $skipped];
    }

    /**
     * Import Realisasi Anggaran detail rows for a parent period (replaces existing rows cleanly inside transaction).
     *
     * @return array{inserted: int, skipped: int}
     */
    public function importRealisasiAnggaran(UploadedFile $file, int $parentId, bool $replaceExisting = true): array
    {
        $rows    = $this->readSheetRows($file);
        $model   = new RealisasiAnggaranDetailModel();
        $db      = \Config\Database::connect();
        $now     = date('Y-m-d H:i:s');
        $batch   = [];
        $skipped = 0;

        foreach ($rows as $index => $col) {
            if ($index === 0) {
                continue;
            }

            $uraian = sanitize_spreadsheet_cell($col[0] ?? '');
            if ($uraian === '') {
                $skipped++;
                continue;
            }

            $batch[] = [
                'id_realisasi_anggaran'          => $parentId,
                'uraian_belanja'                 => $uraian,
                'pagu_dipa'                      => sanitize_spreadsheet_cell($col[1] ?? '0', true),
                'realisasi_sd_bulan_lalu_rp'     => sanitize_spreadsheet_cell($col[2] ?? '0', true),
                'realisasi_sd_bulan_lalu_persen' => sanitize_spreadsheet_cell($col[3] ?? '0', true),
                'realisasi_bulan_ini_rp'         => sanitize_spreadsheet_cell($col[4] ?? '0', true),
                'realisasi_bulan_ini_persen'     => sanitize_spreadsheet_cell($col[5] ?? '0', true),
                'realisasi_sd_bulan_ini_rp'      => sanitize_spreadsheet_cell($col[6] ?? '0', true),
                'realisasi_sd_bulan_ini_persen'  => sanitize_spreadsheet_cell($col[7] ?? '0', true),
                'sisa_dana_sd_bulan_ini_rp'      => sanitize_spreadsheet_cell($col[8] ?? '0', true),
                'sisa_dana_sd_bulan_ini_persen'  => sanitize_spreadsheet_cell($col[9] ?? '0', true),
                'created_at'                     => $now,
                'updated_at'                     => $now,
            ];
        }

        if ($batch === []) {
            throw new RuntimeException('File Excel tidak memiliki baris data yang valid.');
        }

        $db->transStart();
        if ($replaceExisting) {
            $model->where('id_realisasi_anggaran', $parentId)->delete();
        }
        $db->table('realisasi_anggaran_detail')->insertBatch($batch);
        $db->transComplete();

        if (! $db->transStatus()) {
            throw new RuntimeException('Gagal mengimpor detail Realisasi Anggaran.');
        }

        return ['inserted' => count($batch), 'skipped' => $skipped];
    }

    /**
     * Import Realisasi PNBP detail rows for a parent period (replaces existing rows cleanly inside transaction).
     *
     * @return array{inserted: int, skipped: int}
     */
    public function importRealisasiPnbp(UploadedFile $file, int $parentId, bool $replaceExisting = true): array
    {
        $rows    = $this->readSheetRows($file);
        $model   = new RealisasiPnbpDetailModel();
        $db      = \Config\Database::connect();
        $now     = date('Y-m-d H:i:s');
        $batch   = [];
        $skipped = 0;

        foreach ($rows as $index => $col) {
            if ($index === 0) {
                continue;
            }

            $map    = sanitize_spreadsheet_cell($col[0] ?? '');
            $uraian = sanitize_spreadsheet_cell($col[1] ?? '');
            if ($map === '' && $uraian === '') {
                $skipped++;
                continue;
            }

            $batch[] = [
                'id_realisasi_pnbp' => $parentId,
                'map'               => $map,
                'uraian_jenis_pnbp' => $uraian,
                'umum'              => sanitize_spreadsheet_cell($col[2] ?? '0', true),
                'fungsional'        => sanitize_spreadsheet_cell($col[3] ?? '0', true),
                'jumlah'            => sanitize_spreadsheet_cell($col[4] ?? '0', true),
                'created_at'        => $now,
                'updated_at'        => $now,
            ];
        }

        if ($batch === []) {
            throw new RuntimeException('File Excel tidak memiliki baris data yang valid.');
        }

        $db->transStart();
        if ($replaceExisting) {
            $model->where('id_realisasi_pnbp', $parentId)->delete();
        }
        $db->table('realisasi_pnbp_detail')->insertBatch($batch);
        $db->transComplete();

        if (! $db->transStatus()) {
            throw new RuntimeException('Gagal mengimpor detail Realisasi PNBP.');
        }

        return ['inserted' => count($batch), 'skipped' => $skipped];
    }
}
