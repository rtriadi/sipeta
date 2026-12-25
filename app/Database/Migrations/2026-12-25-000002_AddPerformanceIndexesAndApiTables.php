<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds performance indexes to all 29 previously unindexed SIPETA tables
 * and creates api_tokens & api_keys tables for the REST API v1.
 */
class AddPerformanceIndexesAndApiTables extends Migration
{
    public function up(): void
    {
        // API Bearer Tokens (SHA-256 hashed, revocable, expiring)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'api-client'],
            'token_hash'   => ['type' => 'VARCHAR', 'constraint' => 64],
            'abilities'    => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => '*'],
            'last_used_at' => ['type' => 'DATETIME', 'null' => true],
            'expires_at'   => ['type' => 'DATETIME', 'null' => true],
            'revoked_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('token_hash', 'uq_api_tokens_hash');
        $this->forge->addKey('user_id', false, false, 'idx_api_tokens_user');
        $this->forge->createTable('api_tokens', true);

        // API Partner Keys (optional X-API-Key for higher rate limits & partner analytics)
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 120],
            'key_prefix'         => ['type' => 'VARCHAR', 'constraint' => 16],
            'key_hash'           => ['type' => 'VARCHAR', 'constraint' => 64],
            'rate_limit_per_min' => ['type' => 'INT', 'constraint' => 11, 'default' => 300],
            'is_active'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'last_used_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('key_hash', 'uq_api_keys_hash');
        $this->forge->createTable('api_keys', true);

        // Performance indexes on all existing tables (idempotent across MySQL & SQLite)
        $indexes = [
            ['aset_inventaris', 'idx_aset_tahun', ['tahun']],
            ['lhkasn', 'idx_lhkasn_tahun', ['tahun']],
            ['lkjip', 'idx_lkjip_tahun', ['tahun']],
            ['tahunan', 'idx_tahunan_tahun', ['tahun']],
            ['keuangan', 'idx_keuangan_tahun_sem', ['tahun', 'semester']],
            ['pengaduan', 'idx_pengaduan_tahun_bulan', ['tahun', 'bulan']],
            ['keuangan_perkara', 'idx_keupkr_tahun_bulan', ['tahun', 'bulan']],
            ['biaya_perkara', 'idx_bp_tahun', ['tahun']],
            ['biaya_perkara_detail', 'idx_bpd_parent_bulan', ['id_biaya_perkara', 'bulan']],
            ['calk', 'idx_calk_tahun', ['tahun']],
            ['calk_detail', 'idx_calkd_parent_dipa', ['id_calk', 'dipa']],
            ['dipa', 'idx_dipa_tahun', ['tahun']],
            ['dipa_detail', 'idx_dipad_parent_dipa', ['id_dipa', 'dipa']],
            ['rkakl', 'idx_rkakl_tahun', ['tahun']],
            ['rkakl_detail', 'idx_rkakld_parent_dipa', ['id_rkakl', 'dipa']],
            ['neraca', 'idx_neraca_tahun', ['tahun']],
            ['neraca_detail', 'idx_neracad_parent_dipa', ['id_neraca', 'dipa']],
            ['lhkpn', 'idx_lhkpn_tahun', ['tahun']],
            ['lhkpn_detail', 'idx_lhkpnd_parent', ['id_lhkpn']],
            ['informasi_publik', 'idx_ip_tahun', ['tahun']],
            ['informasi_publik_detail', 'idx_ipd_parent_bulan', ['id_informasi_publik', 'bulan']],
            ['realisasi_anggaran', 'idx_ra_tahun_bulan', ['tahun', 'bulan']],
            ['realisasi_anggaran_detail', 'idx_rad_parent', ['id_realisasi_anggaran']],
            ['realisasi_pnbp', 'idx_rpnbp_tahun_sem', ['tahun', 'semester']],
            ['realisasi_pnbp_detail', 'idx_rpnbpd_parent', ['id_realisasi_pnbp']],
            ['rating', 'idx_rating_nilai', ['rating']],
            ['rating', 'idx_rating_ip', ['ip']],
            ['pengguna', 'idx_pengguna_username', ['username']],
            ['pengguna', 'idx_pengguna_nip', ['nip']],
        ];

        $driver = strtolower($this->db->DBDriver);
        foreach ($indexes as [$table, $name, $cols]) {
            if (! $this->db->tableExists($table)) {
                continue;
            }
            $existing = array_map(
                static fn ($idx) => strtolower((string) $idx->name),
                $this->db->getIndexData($table)
            );
            if (in_array(strtolower($name), $existing, true)) {
                continue;
            }
            $colSql = implode(', ', array_map(
                static fn (string $c): string => $driver === 'sqlite3' ? '"' . $c . '"' : '`' . $c . '`',
                $cols
            ));
            if ($driver === 'sqlite3') {
                $this->db->query("CREATE INDEX IF NOT EXISTS \"{$name}\" ON \"{$table}\" ({$colSql})");
            } else {
                // Prefix length for varchar(255) composite indexes under utf8mb4 if needed
                $mysqlCols = implode(', ', array_map(
                    static fn (string $c): string => in_array($c, ['bulan', 'tahun', 'ip', 'username', 'nip'], true)
                        && in_array($table, ['pengaduan', 'keuangan_perkara', 'biaya_perkara_detail', 'informasi_publik_detail', 'realisasi_anggaran', 'rating', 'pengguna'], true)
                        ? "`{$c}`(100)"
                        : "`{$c}`",
                    $cols
                ));
                $this->db->query("ALTER TABLE `{$table}` ADD INDEX `{$name}` ({$mysqlCols})");
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('api_tokens', true);
        $this->forge->dropTable('api_keys', true);
    }
}
