<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use App\Models\LaporanDokumenModel;
use App\Models\LaporanTahunModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class BackupDatabaseTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = TestSeeder::class;

    private function adminSession(): array
    {
        return [
            'log'     => true,
            'user_id' => 1,
            'nama'    => 'Administrator SIPETA',
            'role'    => 'admin',
            'level'   => 1,
        ];
    }

    public function testGuestAndMonitorAreBlockedFromBackup(): void
    {
        $this->get('backup')->assertRedirectTo(base_url('auth'));

        $monitorSession = [
            'log'     => true,
            'user_id' => 2,
            'nama'    => 'Sekretaris Monitoring',
            'role'    => 'monitor',
            'level'   => 5,
        ];

        $this->withSession($monitorSession)->get('backup')->assertRedirectTo(base_url('monitoring'));
        $this->withSession($monitorSession)
            ->post('backup/download', [csrf_token() => csrf_hash()])
            ->assertRedirectTo(base_url('monitoring'));
    }

    public function testGetDownloadEndpointIsNotAllowed(): void
    {
        $thrown = false;
        try {
            $this->withSession($this->adminSession())->get('backup/download');
        } catch (\CodeIgniter\Exceptions\PageNotFoundException) {
            $thrown = true;
        }
        $this->assertTrue($thrown, 'GET /backup/download must not be allowed (POST + CSRF only)');
    }

    public function testAdminCanViewBackupPageAndDownloadCompleteSqlDump(): void
    {
        $yearId = (int) (new LaporanTahunModel())->insert([
            'jenis_laporan' => 'dipa',
            'tahun'         => 2026,
        ], true);

        (new LaporanDokumenModel())->insert([
            'id_laporan_tahun' => $yearId,
            'nama'             => "DIPA 01 'Khusus' Tahun 2026",
            'laporan'          => 'https://drive.google.com/file/d/backup-test/view',
        ]);

        // View page shows tables summary
        $page = $this->withSession($this->adminSession())->get('backup');
        $page->assertStatus(200);
        $page->assertSee('Backup Database MySQL');
        $page->assertSee('laporan_tahun');
        $page->assertSee('laporan_dokumen');

        // POST /backup/download streams valid MySQL-compatible .sql dump with data
        $res = $this->withSession($this->adminSession())->post('backup/download', [
            'format'     => 'sql',
            csrf_token() => csrf_hash(),
        ]);
        $res->assertStatus(200);

        $disp = $res->response()->getHeaderLine('Content-Disposition');
        $this->assertStringContainsString('attachment;', $disp);
        $this->assertMatchesRegularExpression('/sipeta_backup_\d{8}_\d{6}\.sql/', $disp);
        $this->assertStringContainsString('no-store', $res->response()->getHeaderLine('Cache-Control'));

        $sql = (string) $res->response()->getBody();
        $this->assertStringContainsString('SET FOREIGN_KEY_CHECKS = 0;', $sql);
        $this->assertStringContainsString('DROP TABLE IF EXISTS `laporan_tahun`;', $sql);
        $this->assertStringContainsString('CREATE TABLE `laporan_dokumen`', $sql);
        $this->assertStringContainsString('INSERT INTO `laporan_dokumen`', $sql);
        $this->assertStringContainsString("DIPA 01 \\'Khusus\\' Tahun 2026", $sql);
        $this->assertStringContainsString('https://drive.google.com/file/d/backup-test/view', $sql);
        $this->assertStringContainsString('SET FOREIGN_KEY_CHECKS = 1;', $sql);

        // Optional gzip compressed download works when gzencode is available
        if (function_exists('gzencode')) {
            $gz = $this->withSession($this->adminSession())->post('backup/download', [
                'format'     => 'gz',
                csrf_token() => csrf_hash(),
            ]);
            $gz->assertStatus(200);
            $this->assertStringContainsString('.sql.gz', $gz->response()->getHeaderLine('Content-Disposition'));
            $decoded = gzdecode((string) $gz->response()->getBody());
            $this->assertIsString($decoded);
            $this->assertStringContainsString('INSERT INTO `laporan_dokumen`', $decoded);
        }
    }
}

