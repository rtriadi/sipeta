<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Single source of truth for all 16 SIPETA transparency datasets.
 * All 16 reports share the unified 2-level yearly document model:
 * `laporan_tahun` (jenis_laporan + tahun) -> `laporan_dokumen` (nama + tautan Google Drive/URL).
 */
class ReportCatalog extends BaseConfig
{
    /**
     * @var array<string, array<string, mixed>>
     */
    public array $reports = [
        'dipa' => [
            'slug'          => 'dipa',
            'legacy_kode'   => 'dipa',
            'embed_code'    => 1,
            'title'         => 'DIPA',
            'full_title'    => 'Daftar Isian Pelaksanaan Anggaran (DIPA)',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'dipa',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen DIPA 01 dan DIPA 04 per tahun anggaran.',
        ],
        'rkakl' => [
            'slug'          => 'rkakl',
            'legacy_kode'   => 'rkakl',
            'embed_code'    => 2,
            'title'         => 'RKA-KL',
            'full_title'    => 'Rencana Kerja dan Anggaran Kementerian/Lembaga (RKA-KL)',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'rkakl',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen RKA-KL DIPA 01 dan DIPA 04 per tahun anggaran.',
        ],
        'neraca' => [
            'slug'          => 'neraca',
            'legacy_kode'   => 'neraca',
            'embed_code'    => 3,
            'title'         => 'Neraca Keuangan',
            'full_title'    => 'Laporan Neraca Keuangan',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'neraca',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan neraca DIPA 01 dan DIPA 04 per tahun.',
        ],
        'calk' => [
            'slug'          => 'calk',
            'legacy_kode'   => 'calk',
            'embed_code'    => 4,
            'title'         => 'CALK',
            'full_title'    => 'Catatan atas Laporan Keuangan (CALK)',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'calk',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen Catatan atas Laporan Keuangan DIPA 01 dan DIPA 04.',
        ],
        'realisasi-anggaran' => [
            'slug'          => 'realisasi-anggaran',
            'legacy_kode'   => 'realisasi_anggaran',
            'embed_code'    => 5,
            'title'         => 'Realisasi Anggaran',
            'full_title'    => 'Laporan Realisasi Anggaran',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'realisasianggaran',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan realisasi anggaran dan penyerapan DIPA per tahun.',
        ],
        'realisasi-pnbp' => [
            'slug'          => 'realisasi-pnbp',
            'legacy_kode'   => 'realisasi_pnbp',
            'embed_code'    => 6,
            'title'         => 'Realisasi PNBP',
            'full_title'    => 'Laporan Realisasi Penerimaan Negara Bukan Pajak (PNBP)',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'realisasipnbp',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan realisasi penerimaan PNBP per tahun.',
        ],
        'keuangan' => [
            'slug'          => 'keuangan',
            'legacy_kode'   => 'keuangan',
            'embed_code'    => 13,
            'title'         => 'Laporan Keuangan',
            'full_title'    => 'Laporan Keuangan',
            'category'      => 'keuangan',
            'category_lbl'  => 'Keuangan & Anggaran',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'keuangan',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan keuangan semesteran dan tahunan.',
        ],
        'biaya-perkara' => [
            'slug'          => 'biaya-perkara',
            'legacy_kode'   => 'biaya_perkara',
            'embed_code'    => 12,
            'title'         => 'Biaya Perkara',
            'full_title'    => 'Laporan Keuangan Biaya Perkara',
            'category'      => 'perkara_publik',
            'category_lbl'  => 'Perkara & Layanan Publik',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'biayaperkara',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan pengelolaan biaya perkara per tahun.',
        ],
        'keuangan-perkara' => [
            'slug'          => 'keuangan-perkara',
            'legacy_kode'   => 'keuangan_perkara',
            'embed_code'    => 16,
            'title'         => 'Keuangan Perkara',
            'full_title'    => 'Laporan Rincian Keuangan Perkara',
            'category'      => 'perkara_publik',
            'category_lbl'  => 'Perkara & Layanan Publik',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'keuanganperkara',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen rincian keuangan perkara per tahun.',
        ],
        'informasi-publik' => [
            'slug'          => 'informasi-publik',
            'legacy_kode'   => 'informasi_publik',
            'embed_code'    => 11,
            'title'         => 'Informasi Publik',
            'full_title'    => 'Laporan Layanan Informasi Publik (PPID)',
            'category'      => 'perkara_publik',
            'category_lbl'  => 'Perkara & Layanan Publik',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'informasipublik',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan pelayanan permohonan informasi publik PPID per tahun.',
        ],
        'pengaduan' => [
            'slug'          => 'pengaduan',
            'legacy_kode'   => 'pengaduan',
            'embed_code'    => 15,
            'title'         => 'Pelayanan Pengaduan',
            'full_title'    => 'Laporan Pelayanan Pengaduan Masyarakat',
            'category'      => 'perkara_publik',
            'category_lbl'  => 'Perkara & Layanan Publik',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'pengaduan',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan pelayanan dan tindak lanjut pengaduan masyarakat per tahun.',
        ],
        'tahunan' => [
            'slug'          => 'tahunan',
            'legacy_kode'   => 'tahunan',
            'embed_code'    => 10,
            'title'         => 'Laporan Tahunan',
            'full_title'    => 'Laporan Pelaksanaan Kegiatan Tahunan',
            'category'      => 'kinerja_kepatuhan',
            'category_lbl'  => 'Kinerja & Kepatuhan',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'tahunan',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen laporan tahunan pelaksanaan tugas Pengadilan Agama Gorontalo.',
        ],
        'lkjip' => [
            'slug'          => 'lkjip',
            'legacy_kode'   => 'lkjip',
            'embed_code'    => 14,
            'title'         => 'LKjIP (SAKIP)',
            'full_title'    => 'Laporan Kinerja Instansi Pemerintah (LKjIP)',
            'category'      => 'kinerja_kepatuhan',
            'category_lbl'  => 'Kinerja & Kepatuhan',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'lkjip',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen akuntabilitas kinerja instansi pemerintah (SAKIP) per tahun.',
        ],
        'aset-inventaris' => [
            'slug'          => 'aset-inventaris',
            'legacy_kode'   => 'asetinventaris',
            'embed_code'    => 9,
            'title'         => 'Aset & Inventaris',
            'full_title'    => 'Daftar Aset dan Inventaris Barang Milik Negara',
            'category'      => 'kinerja_kepatuhan',
            'category_lbl'  => 'Kinerja & Kepatuhan',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'asetinventaris',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen daftar inventarisasi aset dan BMN per tahun.',
        ],
        'lhkpn' => [
            'slug'          => 'lhkpn',
            'legacy_kode'   => 'lhkpn',
            'embed_code'    => 7,
            'title'         => 'LHKPN',
            'full_title'    => 'Laporan Harta Kekayaan Penyelenggara Negara (LHKPN)',
            'category'      => 'kinerja_kepatuhan',
            'category_lbl'  => 'Kinerja & Kepatuhan',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'lhkpn',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen kepatuhan pelaporan LHKPN pejabat per tahun.',
        ],
        'lhkasn' => [
            'slug'          => 'lhkasn',
            'legacy_kode'   => 'lhkasn',
            'embed_code'    => 8,
            'title'         => 'LHKASN / LHK',
            'full_title'    => 'Laporan Harta Kekayaan Aparatur Sipil Negara (LHKASN)',
            'category'      => 'kinerja_kepatuhan',
            'category_lbl'  => 'Kinerja & Kepatuhan',
            'table'         => 'laporan_tahun',
            'detail_table'  => 'laporan_dokumen',
            'detail_fk'     => 'id_laporan_tahun',
            'detail_type'   => 'unified_doc_link',
            'period_type'   => 'year',
            'admin_route'   => 'lhkasn',
            'fields'        => ['id', 'jenis_laporan', 'tahun', 'created_at', 'updated_at'],
            'detail_fields' => ['id', 'id_laporan_tahun', 'nama', 'laporan', 'created_at', 'updated_at'],
            'sortable'      => ['id', 'tahun', 'created_at'],
            'description'   => 'Dokumen rekapitulasi kepatuhan LHKASN per tahun.',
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
