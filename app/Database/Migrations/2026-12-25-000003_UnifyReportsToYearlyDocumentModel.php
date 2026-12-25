<?php

namespace App\Database\Migrations;

use App\Services\LegacyReportMigrator;
use CodeIgniter\Database\Migration;

/**
 * Unifies all 16 SIPETA transparency reports into a single consistent 2-level model:
 * 1. `laporan_tahun` (jenis_laporan + tahun)
 * 2. `laporan_dokumen` (id_laporan_tahun + nama + Google Drive/URL link)
 *
 * Non-destructively migrates existing link documents from all legacy tables so zero archives are lost.
 */
class UnifyReportsToYearlyDocumentModel extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('laporan_tahun')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'jenis_laporan' => ['type' => 'VARCHAR', 'constraint' => 64],
                'tahun'         => ['type' => 'INT', 'constraint' => 4, 'unsigned' => true],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['jenis_laporan', 'tahun'], 'uq_laporan_tahun_jenis_tahun');
            $this->forge->addKey('tahun', false, false, 'idx_laporan_tahun_tahun');
            $this->forge->createTable('laporan_tahun', true);
        }

        if (! $this->db->tableExists('laporan_dokumen')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'id_laporan_tahun' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'nama'             => ['type' => 'VARCHAR', 'constraint' => 255],
                'laporan'          => ['type' => 'VARCHAR', 'constraint' => 500],
                'created_at'       => ['type' => 'DATETIME', 'null' => true],
                'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('id_laporan_tahun', false, false, 'idx_laporan_dokumen_tahun_id');
            $this->forge->createTable('laporan_dokumen', true);
        }

        LegacyReportMigrator::migrateAll($this->db);
    }

    public function down(): void
    {
        $this->forge->dropTable('laporan_dokumen', true);
        $this->forge->dropTable('laporan_tahun', true);
    }
}

