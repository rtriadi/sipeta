<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use App\Models\DipaDetailModel;
use App\Models\DipaModel;
use App\Models\KeuanganPerkaraModel;
use App\Models\ModelAuth;
use App\Services\MonitoringService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class SecurityAndAuthTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = TestSeeder::class;

    public function testLegacySha1PasswordIsVerifiedAndTransparentlyUpgraded(): void
    {
        $authModel = new ModelAuth();
        $user      = $authModel->findByUsername('monitor');
        $this->assertNotNull($user);
        $this->assertSame(40, strlen((string) $user['password']));

        $this->assertTrue($authModel->verifyAndUpgradePassword($user, 'LegacyPass123!'));

        $upgraded = $authModel->findByUsername('monitor');
        $this->assertNotNull($upgraded);
        $this->assertTrue(str_starts_with((string) $upgraded['password'], '$'));
        $this->assertTrue(password_verify('LegacyPass123!', (string) $upgraded['password']));
    }

    public function testMonitorRoleIsBlockedFromAdminRoutesServerSide(): void
    {
        $sessionData = [
            'log'     => true,
            'user_id' => 2,
            'nama'    => 'Sekretaris Monitoring',
            'role'    => 'monitor',
            'level'   => 5,
        ];

        // Monitor CAN access /monitoring
        $ok = $this->withSession($sessionData)->get('monitoring');
        $ok->assertStatus(200);
        $ok->assertSee('Monitoring Kelengkapan Laporan');

        // Monitor CANNOT access admin web route /pengguna (redirected to /monitoring)
        $blockedWeb = $this->withSession($sessionData)->get('pengguna');
        $blockedWeb->assertRedirectTo(base_url('monitoring'));

        // Monitor CANNOT access admin AJAX route /dipa/show (403 Problem+JSON)
        $blockedAjax = $this->withSession($sessionData)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->get('dipa/show');
        $blockedAjax->assertStatus(403);
    }

    public function testInactiveUserSessionIsImmediatelyInvalidated(): void
    {
        $sessionData = [
            'log'     => true,
            'user_id' => 3, // status = 0 in TestSeeder
            'nama'    => 'Akun Nonaktif',
            'role'    => 'admin',
            'level'   => 1,
        ];

        $res = $this->withSession($sessionData)->get('dipa');
        $res->assertRedirectTo(base_url('auth'));
    }

    public function testAutoRouteAndGetDeletesAreDisabled(): void
    {
        $adminSession = [
            'log'     => true,
            'user_id' => 1,
            'nama'    => 'Administrator SIPETA',
            'role'    => 'admin',
            'level'   => 1,
        ];

        // GET delete routes and AutoRoute ResponseTrait exposure must throw PageNotFoundException (404)
        $blockedPaths = [
            'pengguna/destroy/2',
            'jabatan/delete/5',
            'dipa/hapus/1',
            'api/respond/spoofed/200',
        ];
        foreach ($blockedPaths as $path) {
            $thrown = false;
            try {
                $this->withSession($adminSession)->get($path);
            } catch (\CodeIgniter\Exceptions\PageNotFoundException) {
                $thrown = true;
            }
            $this->assertTrue($thrown, "Expected 404 PageNotFoundException for GET {$path}");
        }
    }

    public function testValidationRuleInjectionIsNeutralized(): void
    {
        $adminSession = [
            'log'     => true,
            'user_id' => 1,
            'nama'    => 'Administrator SIPETA',
            'role'    => 'admin',
            'level'   => 1,
        ];

        $this->db->table('tahunan')->insert([
            'id'         => 1,
            'tahun'      => 2025,
            'nama'       => 'Laporan Tahunan 2025',
            'laporan'    => 'https://drive.google.com/file/d/demo/view',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Attempt CRITICAL-01 payload in `id` field
        $res = $this->withSession($adminSession)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->post('tahunan/update', [
                'id'           => '1]|phpinfo|max_length[999',
                'tahun'        => '2025',
                'nama'         => 'Updated Name',
                'laporan'      => 'https://drive.google.com/file/d/demo2/view',
                csrf_token()   => csrf_hash(),
            ]);

        // Cast to (int) 1 -> safely updates without executing phpinfo
        $res->assertStatus(200);
        $this->assertStringNotContainsString('PHP Version', $res->getBody());
    }

    public function testStoredXssInRatingIsEscapedInAdminView(): void
    {
        $payload = '<script>alert("xss")</script>';
        $this->db->table('rating')->insert([
            'ip'         => '198.51.100.10',
            'nama'       => $payload,
            'rating'     => '5',
            'keterangan' => '<img src=x onerror=alert(1)>',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $adminSession = [
            'log'     => true,
            'user_id' => 1,
            'nama'    => 'Administrator SIPETA',
            'role'    => 'admin',
            'level'   => 1,
        ];

        $res = $this->withSession($adminSession)->get('rating');
        $res->assertStatus(200);
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $res->getBody());
        $this->assertStringNotContainsString('<img src=x onerror=alert(1)>', $res->getBody());
        $this->assertStringContainsString('&lt;script&gt;', $res->getBody());
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $res->getBody());
    }

    public function testKeuanganPerkaraUpsertInsertsAndUpdatesProperly(): void
    {
        $model = new KeuanganPerkaraModel();
        $row   = [
            'bulan' => 'Januari', 'tahun' => '2026', 'saldo_awal' => '1000', 'penerimaan' => '500',
            'biaya_proses_atk_pemberkasan' => '0', 'biaya_panggilan' => '0', 'biaya_penerjemah' => '0',
            'biaya_pemberitahuan' => '0', 'biaya_sita' => '0', 'biaya_pemeriksaan_setempat' => '0',
            'biaya_sumpah' => '0', 'biaya_saksi_ahli' => '0', 'biaya_pengiriman' => '0',
            'materai' => '0', 'pnbp_biaya_pendaftaran' => '0', 'redaksi' => '0', 'pnbp_lain_lain' => '0',
            'pengembalian_sisa_panjar' => '0', 'biaya_lain_lain' => '0', 'saldo_akhir' => '1500', 'jumlah' => '1500',
        ];

        $this->assertSame('inserted', $model->upsertByPeriod($row));
        $row['saldo_akhir'] = '2500';
        $this->assertSame('updated', $model->upsertByPeriod($row));

        $saved = $model->where('bulan', 'Januari')->where('tahun', '2026')->first();
        $this->assertNotNull($saved);
        $this->assertSame('2500', $saved['saldo_akhir']);
    }

    public function testCascadingDeleteAndAccurateMonitoringStatus(): void
    {
        $dipaModel   = new DipaModel();
        $detailModel = new DipaDetailModel();

        $parentId = (int) $dipaModel->insert(['tahun' => 2026], true);

        // Parent with 0 details must be 'incomplete' (not falsely 'uploaded')
        $check1  = (new MonitoringService())->getCompleteness(2026);
        $dipaMod = array_values(array_filter($check1['modules'], static fn ($m) => $m['slug'] === 'dipa'))[0];
        $this->assertSame('incomplete', $dipaMod['status']);
        $this->assertFalse($dipaMod['is_uploaded']);

        // Adding detail flips status to 'uploaded'
        $detailModel->insert(['id_dipa' => $parentId, 'dipa' => '01', 'laporan' => 'https://drive.google.com/file/d/a/view']);
        $check2   = (new MonitoringService())->getCompleteness(2026);
        $dipaMod2 = array_values(array_filter($check2['modules'], static fn ($m) => $m['slug'] === 'dipa'))[0];
        $this->assertSame('uploaded', $dipaMod2['status']);
        $this->assertSame(1, $dipaMod2['record_count']);

        // Cascading delete removes both parent and detail rows
        $this->assertTrue($dipaModel->deleteWithDetails($parentId));
        $this->assertSame(0, $dipaModel->where('id', $parentId)->countAllResults());
        $this->assertSame(0, $detailModel->where('id_dipa', $parentId)->countAllResults());
    }

    public function testGuestPortalAndEmbedInformasiWithMissingKodeDoNotCrash(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('informasi')->assertStatus(200);
        $this->get('informasi/1')->assertStatus(200);
        $this->get('api/docs')->assertStatus(200);
    }
}
