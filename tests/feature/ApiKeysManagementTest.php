<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use App\Models\ApiKeyModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class ApiKeysManagementTest extends CIUnitTestCase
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

    private function loginApiToken(string $username, string $password): string
    {
        $res = $this->withBodyFormat('json')->post('api/v1/auth/login', [
            'username'    => $username,
            'password'    => $password,
            'device_name' => 'phpunit-apikeys',
        ]);
        $res->assertStatus(200);

        return (string) json_decode((string) $res->response()->getBody(), true)['data']['access_token'];
    }

    public function testMonitorRoleCannotAccessAdminApiKeysPanelOrApi(): void
    {
        $monitorSession = [
            'log'     => true,
            'user_id' => 2,
            'nama'    => 'Sekretaris Monitoring',
            'role'    => 'monitor',
            'level'   => 5,
        ];

        $this->withSession($monitorSession)->get('apikeys')->assertRedirectTo(base_url('monitoring'));

        $monitorToken = $this->loginApiToken('monitor', 'LegacyPass123!');
        $this->withHeaders(['Authorization' => 'Bearer ' . $monitorToken])
            ->get('api/v1/api-keys')
            ->assertStatus(403);
    }

    public function testAdminWebCrudAndOneTimeHashedKeyLifecycle(): void
    {
        $session = $this->adminSession();

        // Empty state page loads cleanly
        $page = $this->withSession($session)->get('apikeys');
        $page->assertStatus(200);
        $page->assertSee('Manajemen API Keys Mitra');
        $page->assertSee('Belum ada API Key mitra yang dibuat.');

        // Create key via POST + CSRF
        $store = $this->withSession($session)->post('apikeys/store', [
            'name'               => 'Portal PA Gorontalo',
            'rate_limit_per_min' => '500',
            csrf_token()         => csrf_hash(),
        ]);
        $store->assertRedirectTo(base_url('apikeys'));

        $model = new ApiKeyModel();
        $row   = $model->where('name', 'Portal PA Gorontalo')->first();
        $this->assertNotNull($row);
        $this->assertStringStartsWith('spk_', (string) $row['key_prefix']);
        $this->assertSame(64, strlen((string) $row['key_hash']));
        $this->assertSame(500, (int) $row['rate_limit_per_min']);
        $this->assertSame(1, (int) $row['is_active']);

        // Update name & quota
        $upd = $this->withSession($session)->post('apikeys/update', [
            'id'                 => (string) $row['id'],
            'name'               => 'Aplikasi IS PA Gorontalo',
            'rate_limit_per_min' => '1000',
            csrf_token()         => csrf_hash(),
        ]);
        $upd->assertRedirectTo(base_url('apikeys'));
        $afterUpd = $model->find((int) $row['id']);
        $this->assertSame('Aplikasi IS PA Gorontalo', $afterUpd['name']);
        $this->assertSame(1000, (int) $afterUpd['rate_limit_per_min']);

        // Toggle active -> inactive
        $this->withSession($session)->post('apikeys/toggle/' . $row['id'], [csrf_token() => csrf_hash()])
            ->assertRedirectTo(base_url('apikeys'));
        $this->assertSame(0, (int) $model->find((int) $row['id'])['is_active']);

        // Rotate key changes hash & prefix immediately
        $oldHash = (string) $row['key_hash'];
        $this->withSession($session)->post('apikeys/rotate/' . $row['id'], [csrf_token() => csrf_hash()])
            ->assertRedirectTo(base_url('apikeys'));
        $rotated = $model->find((int) $row['id']);
        $this->assertNotSame($oldHash, (string) $rotated['key_hash']);

        // Delete permanently
        $this->withSession($session)->post('apikeys/delete/' . $row['id'], [csrf_token() => csrf_hash()])
            ->assertRedirectTo(base_url('apikeys'));
        $this->assertNull($model->find((int) $row['id']));
    }

    public function testRestApiKeysLifecycleNeverLeaksHashAndTracksUsage(): void
    {
        $adminToken = $this->loginApiToken('admin', 'AdminPass123!');

        // Create via REST API v1 -> returns plain_key once
        $create = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post('api/v1/api-keys', [
                'name'               => 'Mitra Integrasi',
                'rate_limit_per_min' => 600,
            ]);
        $create->assertStatus(201);
        $created = json_decode((string) $create->response()->getBody(), true)['data'];
        $this->assertArrayHasKey('plain_key', $created);
        $this->assertArrayNotHasKey('key_hash', $created);
        $plainKey = (string) $created['plain_key'];
        $keyId    = (int) $created['id'];

        // GET list NEVER exposes key_hash or plain_key
        $list = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])->get('api/v1/api-keys');
        $list->assertStatus(200);
        $listBody = (string) $list->response()->getBody();
        $this->assertStringNotContainsString('key_hash', $listBody);
        $this->assertStringNotContainsString($plainKey, $listBody);

        // Using X-API-Key on public endpoint records last_used_at in DB
        $pub = $this->withHeaders(['X-API-Key' => $plainKey, 'X-Test-RateLimit' => '1'])
            ->get('api/v1/reports');
        $pub->assertStatus(200);
        $tracked = (new ApiKeyModel())->find($keyId);
        $this->assertNotEmpty($tracked['last_used_at']);

        // Rotate via REST API v1 returns brand-new plain_key
        $rot = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->post("api/v1/api-keys/{$keyId}/rotate");
        $rot->assertStatus(200);
        $rotData = json_decode((string) $rot->response()->getBody(), true)['data'];
        $this->assertNotSame($plainKey, (string) $rotData['plain_key']);

        // PATCH updates quota and active state
        $patch = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->patch("api/v1/api-keys/{$keyId}", ['is_active' => false, 'rate_limit_per_min' => 450]);
        $patch->assertStatus(200);
        $patchData = json_decode((string) $patch->response()->getBody(), true)['data'];
        $this->assertFalse($patchData['is_active']);
        $this->assertSame(450, (int) $patchData['rate_limit_per_min']);

        // DELETE returns 204
        $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->delete("api/v1/api-keys/{$keyId}")
            ->assertStatus(204);
    }
}
