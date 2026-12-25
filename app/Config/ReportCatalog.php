<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Single source of truth for all 16 SIPETA transparency datasets.
 * Used across Guest Portal, Admin Monitoring, REST API v1, OpenAPI docs, and Legacy /api adapter.
 */
class ReportCatalog extends BaseConfig
{
    /**
     * @var array<string, array<string, mixed>>
     */
    public array $reports = [
        'dipa' => [
            'slug'         => 'dipa',
            'legacy_kode'  => 'dipa',
            'embed_code'   => 1,
            'title'        => 'DIPA',
            'full_title'   => 'Daftar Isian Pelaksanaan Anggaran (DIPA)',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'dipa',
            'detail_table' => 'dipa_detail',
            'detail_fk'    => 'id_dipa',
            'detail_type'  => 'dipa_link',
            'period_type'  => 'year',
            'admin_route'  => 'dipa',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_dipa', 'dipa', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Dokumen DIPA 01 dan DIPA 04 per tahun anggaran.',
        ],
        'rkakl' => [
            'slug'         => 'rkakl',
            'legacy_kode'  => 'rkakl',
            'embed_code'   => 2,
            'title'        => 'RKA-KL',
            'full_title'   => 'Rencana Kerja dan Anggaran Kementerian/Lembaga (RKA-KL)',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'rkakl',
            'detail_table' => 'rkakl_detail',
            'detail_fk'    => 'id_rkakl',
            'detail_type'  => 'dipa_link',
            'period_type'  => 'year',
            'admin_route'  => 'rkakl',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_rkakl', 'dipa', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Dokumen RKA-KL DIPA 01 dan DIPA 04 per tahun anggaran.',
        ],
        'neraca' => [
            'slug'         => 'neraca',
            'legacy_kode'  => 'neraca',
            'embed_code'   => 3,
            'title'        => 'Neraca Keuangan',
            'full_title'   => 'Laporan Neraca Keuangan Bulanan',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'neraca',
            'detail_table' => 'neraca_detail',
            'detail_fk'    => 'id_neraca',
            'detail_type'  => 'dipa_month_link',
            'period_type'  => 'year',
            'admin_route'  => 'neraca',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_neraca', 'dipa', 'bulan', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Laporan neraca DIPA 01 dan DIPA 04 per bulan dan tahun.',
        ],
        'calk' => [
            'slug'         => 'calk',
            'legacy_kode'  => 'calk',
            'embed_code'   => 4,
            'title'        => 'CALK',
            'full_title'   => 'Catatan atas Laporan Keuangan (CALK)',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'calk',
            'detail_table' => 'calk_detail',
            'detail_fk'    => 'id_calk',
            'detail_type'  => 'dipa_link',
            'period_type'  => 'year',
            'admin_route'  => 'calk',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_calk', 'dipa', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Catatan atas Laporan Keuangan DIPA 01 dan DIPA 04.',
        ],
        'realisasi-anggaran' => [
            'slug'         => 'realisasi-anggaran',
            'legacy_kode'  => 'realisasi_anggaran',
            'embed_code'   => 5,
            'title'        => 'Realisasi Anggaran',
            'full_title'   => 'Laporan Realisasi Anggaran Bulanan',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'realisasi_anggaran',
            'detail_table' => 'realisasi_anggaran_detail',
            'detail_fk'    => 'id_realisasi_anggaran',
            'detail_type'  => 'anggaran_rows',
            'period_type'  => 'year_month',
            'admin_route'  => 'realisasianggaran',
            'fields'       => ['id', 'bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi', 'created_at', 'updated_at'],
            'detail_fields'=> [
                'id', 'id_realisasi_anggaran', 'uraian_belanja', 'pagu_dipa',
                'realisasi_sd_bulan_lalu_rp', 'realisasi_sd_bulan_lalu_persen',
                'realisasi_bulan_ini_rp', 'realisasi_bulan_ini_persen',
                'realisasi_sd_bulan_ini_rp', 'realisasi_sd_bulan_ini_persen',
                'sisa_dana_sd_bulan_ini_rp', 'sisa_dana_sd_bulan_ini_persen',
                'created_at', 'updated_at',
            ],
            'sortable'     => ['id', 'tahun', 'bulan', 'created_at'],
            'description'  => 'Rincian pagu DIPA, realisasi belanja, dan sisa anggaran bulanan.',
        ],
        'realisasi-pnbp' => [
            'slug'         => 'realisasi-pnbp',
            'legacy_kode'  => 'realisasi_pnbp',
            'embed_code'   => 6,
            'title'        => 'Realisasi PNBP',
            'full_title'   => 'Laporan Realisasi Penerimaan Negara Bukan Pajak (PNBP)',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'realisasi_pnbp',
            'detail_table' => 'realisasi_pnbp_detail',
            'detail_fk'    => 'id_realisasi_pnbp',
            'detail_type'  => 'pnbp_rows',
            'period_type'  => 'year_semester',
            'admin_route'  => 'realisasipnbp',
            'fields'       => ['id', 'semester', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_realisasi_pnbp', 'map', 'uraian_jenis_pnbp', 'umum', 'fungsional', 'jumlah', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'semester', 'created_at'],
            'description'  => 'Rincian penerimaan PNBP umum dan fungsional per semester.',
        ],
        'keuangan' => [
            'slug'         => 'keuangan',
            'legacy_kode'  => 'keuangan',
            'embed_code'   => 13,
            'title'        => 'Laporan Keuangan',
            'full_title'   => 'Laporan Keuangan Semesteran',
            'category'     => 'keuangan',
            'category_lbl' => 'Keuangan & Anggaran',
            'table'        => 'keuangan',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_semester_link',
            'period_type'  => 'year_semester',
            'admin_route'  => 'keuangan',
            'fields'       => ['id', 'semester', 'tahun', 'laporan', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'semester', 'created_at'],
            'description'  => 'Dokumen laporan keuangan semester I dan II.',
        ],
        'biaya-perkara' => [
            'slug'         => 'biaya-perkara',
            'legacy_kode'  => 'biaya_perkara',
            'embed_code'   => 12,
            'title'        => 'Biaya Perkara',
            'full_title'   => 'Laporan Keuangan Biaya Perkara Bulanan',
            'category'     => 'perkara_publik',
            'category_lbl' => 'Perkara & Layanan Publik',
            'table'        => 'biaya_perkara',
            'detail_table' => 'biaya_perkara_detail',
            'detail_fk'    => 'id_biaya_perkara',
            'detail_type'  => 'month_link',
            'period_type'  => 'year',
            'admin_route'  => 'biayaperkara',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_biaya_perkara', 'bulan', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Dokumen laporan pengelolaan biaya perkara setiap bulan.',
        ],
        'keuangan-perkara' => [
            'slug'         => 'keuangan-perkara',
            'legacy_kode'  => 'keuangan_perkara',
            'embed_code'   => 16,
            'title'        => 'Keuangan Perkara (Detail)',
            'full_title'   => 'Rincian Transaksi Keuangan Perkara Bulanan',
            'category'     => 'perkara_publik',
            'category_lbl' => 'Perkara & Layanan Publik',
            'table'        => 'keuangan_perkara',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_keuangan_perkara',
            'period_type'  => 'year_month',
            'admin_route'  => 'keuanganperkara',
            'fields'       => [
                'id', 'bulan', 'tahun', 'saldo_awal', 'penerimaan', 'biaya_proses_atk_pemberkasan',
                'biaya_panggilan', 'biaya_penerjemah', 'biaya_pemberitahuan', 'biaya_sita',
                'biaya_pemeriksaan_setempat', 'biaya_sumpah', 'biaya_saksi_ahli', 'biaya_pengiriman',
                'materai', 'pnbp_biaya_pendaftaran', 'redaksi', 'pnbp_lain_lain',
                'pengembalian_sisa_panjar', 'biaya_lain_lain', 'saldo_akhir', 'jumlah',
                'created_at', 'updated_at',
            ],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'bulan', 'created_at'],
            'description'  => 'Rekapitulasi saldo awal, penerimaan, pengeluaran, dan saldo akhir perkara.',
        ],
        'informasi-publik' => [
            'slug'         => 'informasi-publik',
            'legacy_kode'  => 'informasi_publik',
            'embed_code'   => 11,
            'title'        => 'Informasi Publik',
            'full_title'   => 'Laporan Layanan Informasi Publik Bulanan',
            'category'     => 'perkara_publik',
            'category_lbl' => 'Perkara & Layanan Publik',
            'table'        => 'informasi_publik',
            'detail_table' => 'informasi_publik_detail',
            'detail_fk'    => 'id_informasi_publik',
            'detail_type'  => 'month_link',
            'period_type'  => 'year',
            'admin_route'  => 'informasipublik',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_informasi_publik', 'bulan', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Laporan pelayanan permohonan informasi publik PPID per bulan.',
        ],
        'pengaduan' => [
            'slug'         => 'pengaduan',
            'legacy_kode'  => 'pengaduan',
            'embed_code'   => 15,
            'title'        => 'Pelayanan Pengaduan',
            'full_title'   => 'Laporan Pelayanan Pengaduan Masyarakat',
            'category'     => 'perkara_publik',
            'category_lbl' => 'Perkara & Layanan Publik',
            'table'        => 'pengaduan',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_pengaduan',
            'period_type'  => 'year_month',
            'admin_route'  => 'pengaduan',
            'fields'       => ['id', 'bulan', 'tahun', 'jumlah_pengaduan', 'jumlah_tindak_lanjut', 'hakim', 'non_hakim', 'ket', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'bulan', 'created_at'],
            'description'  => 'Rekap jumlah pengaduan, tindak lanjut, dan kategori hakim/non-hakim.',
        ],
        'tahunan' => [
            'slug'         => 'tahunan',
            'legacy_kode'  => 'tahunan',
            'embed_code'   => 10,
            'title'        => 'Laporan Tahunan',
            'full_title'   => 'Laporan Pelaksanaan Kegiatan Tahunan',
            'category'     => 'kinerja_kepatuhan',
            'category_lbl' => 'Kinerja & Kepatuhan',
            'table'        => 'tahunan',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_year_link',
            'period_type'  => 'year',
            'admin_route'  => 'tahunan',
            'fields'       => ['id', 'tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'nama', 'created_at'],
            'description'  => 'Laporan tahunan pelaksanaan tugas Pengadilan Agama Gorontalo.',
        ],
        'lkjip' => [
            'slug'         => 'lkjip',
            'legacy_kode'  => 'lkjip',
            'embed_code'   => 14,
            'title'        => 'LKjIP (SAKIP)',
            'full_title'   => 'Laporan Kinerja Instansi Pemerintah (LKjIP)',
            'category'     => 'kinerja_kepatuhan',
            'category_lbl' => 'Kinerja & Kepatuhan',
            'table'        => 'lkjip',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_year_link',
            'period_type'  => 'year',
            'admin_route'  => 'lkjip',
            'fields'       => ['id', 'tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'nama', 'created_at'],
            'description'  => 'Dokumen akuntabilitas kinerja instansi pemerintah (SAKIP).',
        ],
        'aset-inventaris' => [
            'slug'         => 'aset-inventaris',
            'legacy_kode'  => 'asetinventaris',
            'embed_code'   => 9,
            'title'        => 'Aset & Inventaris',
            'full_title'   => 'Daftar Aset dan Inventaris Barang Milik Negara',
            'category'     => 'kinerja_kepatuhan',
            'category_lbl' => 'Kinerja & Kepatuhan',
            'table'        => 'aset_inventaris',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_year_link',
            'period_type'  => 'year',
            'admin_route'  => 'asetinventaris',
            'fields'       => ['id', 'tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'nama', 'created_at'],
            'description'  => 'Daftar inventarisasi aset dan BMN per tahun.',
        ],
        'lhkpn' => [
            'slug'         => 'lhkpn',
            'legacy_kode'  => 'lhkpn',
            'embed_code'   => 7,
            'title'        => 'LHKPN',
            'full_title'   => 'Laporan Harta Kekayaan Penyelenggara Negara (LHKPN)',
            'category'     => 'kinerja_kepatuhan',
            'category_lbl' => 'Kinerja & Kepatuhan',
            'table'        => 'lhkpn',
            'detail_table' => 'lhkpn_detail',
            'detail_fk'    => 'id_lhkpn',
            'detail_type'  => 'lhkpn_person',
            'period_type'  => 'year',
            'admin_route'  => 'lhkpn',
            'fields'       => ['id', 'tahun', 'created_at', 'updated_at'],
            'detail_fields'=> ['id', 'id_lhkpn', 'nama', 'jabatan', 'laporan', 'created_at', 'updated_at'],
            'sortable'     => ['id', 'tahun', 'created_at'],
            'description'  => 'Bukti kepatuhan pelaporan LHKPN pejabat per tahun.',
        ],
        'lhkasn' => [
            'slug'         => 'lhkasn',
            'legacy_kode'  => 'lhkasn',
            'embed_code'   => 8,
            'title'        => 'LHKASN / LHK',
            'full_title'   => 'Laporan Harta Kekayaan Aparatur Sipil Negara (LHKASN)',
            'category'     => 'kinerja_kepatuhan',
            'category_lbl' => 'Kinerja & Kepatuhan',
            'table'        => 'lhkasn',
            'detail_table' => null,
            'detail_fk'    => null,
            'detail_type'  => 'flat_year_link',
            'period_type'  => 'year',
            'admin_route'  => 'lhkasn',
            'fields'       => ['id', 'tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'detail_fields'=> [],
            'sortable'     => ['id', 'tahun', 'nama', 'created_at'],
            'description'  => 'Dokumen rekapitulasi kepatuhan LHKASN per tahun.',
        ],
    ];

    /**
     * Map legacy /api?kode=... values (including broken listApiIS aliases) to canonical slugs.
     *
     * @var array<string, string>
     */
    public array $legacyAliases = [
        'asetinventaris'       => 'aset-inventaris',
        'aset_inventaris'      => 'aset-inventaris',
        'calk'                 => 'calk',
        'dipa'                 => 'dipa',
        'keuangan'             => 'keuangan',
        'biaya_perkara'        => 'biaya-perkara',
        'keuangan_perkara'     => 'keuangan-perkara',
        'lhkasn'               => 'lhkasn',
        'lhkpn'                => 'lhkpn',
        'lkjip'                => 'lkjip',
        'neraca'               => 'neraca',
        'pengaduan'            => 'pengaduan',
        'informasi_publik'     => 'informasi-publik',
        'permohonan_informasi' => 'informasi-publik',
        'realisasi_anggaran'   => 'realisasi-anggaran',
        'realisasi_pnbp'       => 'realisasi-pnbp',
        'rkakl'                => 'rkakl',
        'tahunan'              => 'tahunan',
    ];

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->reports[$slug] ?? null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByLegacyKode(string $kode): ?array
    {
        $key  = strtolower(trim($kode));
        $slug = $this->legacyAliases[$key] ?? null;

        return $slug !== null ? ($this->reports[$slug] ?? null) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByEmbedCode(int $code): ?array
    {
        foreach ($this->reports as $report) {
            if ((int) $report['embed_code'] === $code) {
                return $report;
            }
        }

        return null;
    }

    /**
     * Group reports by category key for structured UI navigation and portal cards.
     *
     * @return array<string, array{label: string, items: list<array<string, mixed>>}>
     */
    public function grouped(): array
    {
        $groups = [
            'keuangan'          => ['label' => 'Keuangan & Anggaran', 'items' => []],
            'perkara_publik'    => ['label' => 'Perkara & Layanan Publik', 'items' => []],
            'kinerja_kepatuhan' => ['label' => 'Kinerja & Kepatuhan', 'items' => []],
        ];

        foreach ($this->reports as $report) {
            $cat = (string) $report['category'];
            $groups[$cat]['items'][] = $report;
        }

        return $groups;
    }
}
