<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Idempotent baseline schema reconstructed directly from pagoron1_sipeta.sql (30 tables).
 * Safe to run on fresh dev/test databases and skips existing tables on production databases.
 */
class CreateInitialSipetaTables extends Migration
{
    public function up(): void
    {
        $ts = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];

        // 1. jabatan
        $this->forge->addField(array_merge([
            'id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'level' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'kode'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('jabatan', true);

        // 2. pangkat_gol
        $this->forge->addField(array_merge([
            'id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('pangkat_gol', true);

        // 3. pengguna
        $this->forge->addField(array_merge([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nip'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'id_jabatan'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_pangkat_gol' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'username'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'password'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'foto'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 1, 'default' => '1'],
            'keterangan'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('id_jabatan');
        $this->forge->addKey('id_pangkat_gol');
        $this->forge->createTable('pengguna', true);

        // 4-7. Flat yearly link reports (aset_inventaris, lhkasn, lkjip, tahunan)
        foreach (['aset_inventaris', 'lhkasn', 'lkjip', 'tahunan'] as $table) {
            $this->forge->addField(array_merge([
                'id'      => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
                'tahun'   => ['type' => 'INT', 'constraint' => 11],
                'nama'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'laporan' => ['type' => 'VARCHAR', 'constraint' => 255],
            ], $ts));
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable($table, true);
        }

        // 8. tahunan_detail (legacy empty table preserved for schema parity)
        $this->forge->addField(array_merge([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_tahunan' => ['type' => 'INT', 'constraint' => 11],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'laporan'    => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('tahunan_detail', true);

        // 9. keuangan (semester report)
        $this->forge->addField(array_merge([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'semester' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun'    => ['type' => 'INT', 'constraint' => 11],
            'laporan'  => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('keuangan', true);

        // 10. pengaduan
        $this->forge->addField(array_merge([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'bulan'                => ['type' => 'VARCHAR', 'constraint' => 255],
            'tahun'                => ['type' => 'VARCHAR', 'constraint' => 255],
            'jumlah_pengaduan'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'jumlah_tindak_lanjut' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'hakim'                => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'non_hakim'            => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'ket'                  => ['type' => 'TEXT', 'null' => true],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('pengaduan', true);

        // 11. rating
        $this->forge->addField(array_merge([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'ip'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'rating'     => ['type' => 'VARCHAR', 'constraint' => 2],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('rating', true);

        // 12. keuangan_perkara
        $this->forge->addField(array_merge([
            'id'                           => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'bulan'                        => ['type' => 'VARCHAR', 'constraint' => 255],
            'tahun'                        => ['type' => 'VARCHAR', 'constraint' => 255],
            'saldo_awal'                   => ['type' => 'VARCHAR', 'constraint' => 255],
            'penerimaan'                   => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_proses_atk_pemberkasan' => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_panggilan'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_penerjemah'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_pemberitahuan'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_sita'                   => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_pemeriksaan_setempat'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_sumpah'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_saksi_ahli'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_pengiriman'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'materai'                      => ['type' => 'VARCHAR', 'constraint' => 255],
            'pnbp_biaya_pendaftaran'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'redaksi'                      => ['type' => 'VARCHAR', 'constraint' => 255],
            'pnbp_lain_lain'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'pengembalian_sisa_panjar'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'biaya_lain_lain'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'saldo_akhir'                  => ['type' => 'VARCHAR', 'constraint' => 255],
            'jumlah'                       => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('keuangan_perkara', true);

        // 13-19. Yearly parent tables: biaya_perkara, calk, dipa, informasi_publik, lhkpn, neraca, rkakl
        foreach (['biaya_perkara', 'calk', 'dipa', 'informasi_publik', 'lhkpn', 'neraca', 'rkakl'] as $table) {
            $this->forge->addField(array_merge([
                'id'    => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
                'tahun' => ['type' => 'INT', 'constraint' => 11],
            ], $ts));
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable($table, true);
        }

        // 20-21. Month-based detail tables: biaya_perkara_detail, informasi_publik_detail
        foreach (['biaya_perkara_detail' => 'id_biaya_perkara', 'informasi_publik_detail' => 'id_informasi_publik'] as $table => $fk) {
            $this->forge->addField(array_merge([
                'id'      => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
                $fk       => ['type' => 'INT', 'constraint' => 11],
                'bulan'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'laporan' => ['type' => 'VARCHAR', 'constraint' => 255],
            ], $ts));
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable($table, true);
        }

        // 22-24. DIPA (01/04) detail tables: calk_detail, dipa_detail, rkakl_detail
        foreach (['calk_detail' => 'id_calk', 'dipa_detail' => 'id_dipa', 'rkakl_detail' => 'id_rkakl'] as $table => $fk) {
            $this->forge->addField(array_merge([
                'id'      => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
                $fk       => ['type' => 'INT', 'constraint' => 11],
                'dipa'    => ['type' => 'VARCHAR', 'constraint' => 10],
                'laporan' => ['type' => 'VARCHAR', 'constraint' => 255],
            ], $ts));
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable($table, true);
        }

        // 25. neraca_detail
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_neraca' => ['type' => 'INT', 'constraint' => 11],
            'dipa'      => ['type' => 'VARCHAR', 'constraint' => 10],
            'bulan'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'laporan'   => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('neraca_detail', true);

        // 26. lhkpn_detail
        $this->forge->addField(array_merge([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_lhkpn' => ['type' => 'INT', 'constraint' => 11],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'jabatan'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'laporan'  => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('lhkpn_detail', true);

        // 27. realisasi_anggaran
        $this->forge->addField(array_merge([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'bulan'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'tahun'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'satuan_kerja'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'k_l'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'unit_organisasi' => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('realisasi_anggaran', true);

        // 28. realisasi_anggaran_detail
        $this->forge->addField(array_merge([
            'id'                             => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_realisasi_anggaran'          => ['type' => 'INT', 'constraint' => 11],
            'uraian_belanja'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'pagu_dipa'                      => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_sd_bulan_lalu_rp'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_sd_bulan_lalu_persen' => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_bulan_ini_rp'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_bulan_ini_persen'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_sd_bulan_ini_rp'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'realisasi_sd_bulan_ini_persen'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'sisa_dana_sd_bulan_ini_rp'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'sisa_dana_sd_bulan_ini_persen'  => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('realisasi_anggaran_detail', true);

        // 29. realisasi_pnbp
        $this->forge->addField(array_merge([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'semester' => ['type' => 'VARCHAR', 'constraint' => 20],
            'tahun'    => ['type' => 'INT', 'constraint' => 11],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('realisasi_pnbp', true);

        // 30. realisasi_pnbp_detail
        $this->forge->addField(array_merge([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_realisasi_pnbp' => ['type' => 'INT', 'constraint' => 11],
            'map'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'uraian_jenis_pnbp' => ['type' => 'VARCHAR', 'constraint' => 255],
            'umum'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'fungsional'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'jumlah'            => ['type' => 'VARCHAR', 'constraint' => 255],
        ], $ts));
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('realisasi_pnbp_detail', true);
    }

    public function down(): void
    {
        $tables = [
            'realisasi_pnbp_detail', 'realisasi_pnbp',
            'realisasi_anggaran_detail', 'realisasi_anggaran',
            'lhkpn_detail', 'neraca_detail', 'rkakl_detail', 'dipa_detail', 'calk_detail',
            'informasi_publik_detail', 'biaya_perkara_detail',
            'rkakl', 'neraca', 'lhkpn', 'informasi_publik', 'dipa', 'calk', 'biaya_perkara',
            'keuangan_perkara', 'rating', 'pengaduan', 'keuangan',
            'tahunan_detail', 'tahunan', 'lkjip', 'lhkasn', 'aset_inventaris',
            'pengguna', 'pangkat_gol', 'jabatan',
        ];
        foreach ($tables as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
