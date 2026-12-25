<?php

namespace Tests\Feature;

use App\Database\Seeds\TestSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class RestApiV1Test extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = TestSeeder::class;

    private function loginAs(string $username, string $password): string
    {
        $res = $this->withBodyFormat('json')->post('api/v1/auth/login', [
            'username'    => $username,
            'password'    => $password,
            'device_name' => 'phpunit',
        ]);
        $res->assertStatus(200);
        $json = json_decode((string) $res->response()->getBody(), true);

        return (string) $json['data']['access_token'];
    }

    public function testCatalogAndOpenApiSpecReturnValidResponses(): void
    {
        $cat = $this->get('api/v1/reports');
        $cat->assertStatus(200);
        $this->assertStringContainsString('application/json', $cat->response()->getHeaderLine('Content-Type'));
        $json = json_decode((string) $cat->response()->getBody(), true);
        $this->assertSame(15, $json['data']['total']);

        $spec = $this->get('api/v1/openapi.yaml');
        $spec->assertStatus(200);
        $this->assertStringContainsString('openapi: "3.1.0"', $spec->getBody());
    }

    public function testFullRestLifecycleAuthRbacAndProblemDetails(): void
    {
        // Unauthenticated write -> 401 RFC 9457 Problem+JSON
        $unauth = $this->withBodyFormat('json')->post('api/v1/dipa', ['tahun' => 2026]);
        $unauth->assertStatus(401);
        $this->assertStringContainsString('application/problem+json', $unauth->response()->getHeaderLine('Content-Type'));

        // Monitor token -> can read monitoring completeness, CANNOT write DIPA or view users
        $monitorToken = $this->loginAs('monitor', 'LegacyPass123!');
        $monOk        = $this->withHeaders(['Authorization' => 'Bearer ' . $monitorToken])
            ->get('api/v1/monitoring/completeness?tahun=2026');
        $monOk->assertStatus(200);

        $monForbidden = $this->withHeaders(['Authorization' => 'Bearer ' . $monitorToken])
            ->withBodyFormat('json')
            ->post('api/v1/dipa', ['tahun' => 2026]);
        $monForbidden->assertStatus(403);

        $monUsers = $this->withHeaders(['Authorization' => 'Bearer ' . $monitorToken])->get('api/v1/users');
        $monUsers->assertStatus(403);

        // Admin token -> full CRUD lifecycle
        $adminToken = $this->loginAs('admin', 'AdminPass123!');

        // Create parent DIPA (201 Created + Location)
        $created = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post('api/v1/dipa', ['tahun' => 2026]);
        $created->assertStatus(201);
        $this->assertNotEmpty($created->response()->getHeaderLine('Location'));
        $parentId = (int) json_decode((string) $created->response()->getBody(), true)['data']['id'];

        // Duplicate period -> 409 Conflict
        $dup = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post('api/v1/dipa', ['tahun' => 2026]);
        $dup->assertStatus(409);

        // Reject javascript: URL in detail (422)
        $badDetail = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post("api/v1/dipa/{$parentId}/details", [
                'nama'    => 'DIPA 01 Tahun 2026',
                'laporan' => 'javascript:alert(1)',
            ]);
        $badDetail->assertStatus(422);

        // Add valid unified document detail (201)
        $detail = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post("api/v1/dipa/{$parentId}/details", [
                'nama'    => 'DIPA 01 Tahun 2026',
                'laporan' => 'https://drive.google.com/file/d/dipa01-2026/view',
            ]);
        $detail->assertStatus(201);

        // Also verify former numeric endpoint (realisasi-anggaran) accepts unified Year -> Document Link
        $raCreate = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post('api/v1/realisasi-anggaran', ['tahun' => 2026]);
        $raCreate->assertStatus(201);
        $raId = (int) json_decode((string) $raCreate->response()->getBody(), true)['data']['id'];
        $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->withBodyFormat('json')
            ->post("api/v1/realisasi-anggaran/{$raId}/details", [
                'nama'    => 'Realisasi Anggaran Triwulan I 2026',
                'laporan' => 'https://drive.google.com/file/d/ra-q1-2026/view',
            ])
            ->assertStatus(201);

        // Public GET returns paginated collection with nested details & ETag
        $list = $this->get('api/v1/dipa?tahun=2026');
        $list->assertStatus(200);
        $listJson = json_decode((string) $list->response()->getBody(), true);
        $this->assertSame(1, $listJson['meta']['total']);
        $this->assertSame($parentId, $listJson['data'][0]['id']);
        $this->assertCount(1, $listJson['data'][0]['details']);
        $etag = $list->response()->getHeaderLine('ETag');
        $this->assertNotEmpty($etag);

        // Conditional GET with If-None-Match -> 304 Not Modified
        $notMod = $this->withHeaders(['If-None-Match' => $etag])->get('api/v1/dipa?tahun=2026');
        $notMod->assertStatus(304);

        // Users endpoint NEVER exposes password hash
        $users = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])->get('api/v1/users');
        $users->assertStatus(200);
        $this->assertStringNotContainsString('"password"', (string) $users->response()->getBody());

        // Delete parent -> 204 No Content & cascades details
        $del = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])->delete("api/v1/dipa/{$parentId}");
        $del->assertStatus(204);

        $missing = $this->get("api/v1/dipa/{$parentId}");
        $missing->assertStatus(404);
        $this->assertStringContainsString('application/problem+json', $missing->response()->getHeaderLine('Content-Type'));

        // Logout revokes token -> subsequent /me returns 401
        $logout = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])->post('api/v1/auth/logout');
        $logout->assertStatus(204);

        $afterLogout = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])->get('api/v1/auth/me');
        $afterLogout->assertStatus(401);
    }

    public function testLegacyApiAdapterPreservesCompatAndEmitsDeprecationHeaders(): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('laporan_tahun')->insert([
            'id'            => 10,
            'jenis_laporan' => 'dipa',
            'tahun'         => 2025,
            'created_at'    => $now,
        ]);
        $this->db->table('laporan_dokumen')->insert([
            'id'               => 99,
            'id_laporan_tahun' => 10,
            'nama'             => 'DIPA 01 Tahun 2025',
            'laporan'          => 'https://drive.google.com/file/d/dipa2025/view',
            'created_at'       => $now,
        ]);

        // Valid legacy call emits Deprecation, Sunset, Link and preserves parent_id separately from detail id
        $res = $this->get('api?kode=dipa&tahun=2025');
        $res->assertStatus(200);
        $this->assertSame('true', $res->response()->getHeaderLine('Deprecation'));
        $this->assertNotEmpty($res->response()->getHeaderLine('Sunset'));
        $this->assertStringContainsString('/api/v1/dipa', $res->response()->getHeaderLine('Link'));
        $rows = json_decode((string) $res->response()->getBody(), true);
        $this->assertCount(1, $rows);
        $this->assertSame(10, (int) $rows[0]['parent_id']);
        $this->assertSame(99, (int) $rows[0]['id']);
        $this->assertSame('DIPA 01 Tahun 2025', $rows[0]['nama']);

        // Previously broken aliases and merged keuangan_perkara alias now resolve cleanly
        $this->get('api?kode=permohonan_informasi&tahun=2025')->assertStatus(200);
        $this->get('api?kode=keuangan_perkara&tahun=2025')->assertStatus(200);
        $this->get('api/v1/keuangan-perkara')->assertStatus(200);

        // Unknown kode now properly returns HTTP 404 Problem+JSON (not HTTP 200!)
        $notFound = $this->get('api?kode=tidak_ada');
        $notFound->assertStatus(404);
        $this->assertStringContainsString('application/problem+json', $notFound->response()->getHeaderLine('Content-Type'));
    }

    public function testPublicRatingApiAndDuplicateIpProtection(): void
    {
        $first = $this->withBodyFormat('json')->post('api/v1/ratings', [
            'nama'       => 'Warga Gorontalo',
            'rating'     => 5,
            'keterangan' => 'Portal mudah diakses.',
        ]);
        $first->assertStatus(201);

        $dup = $this->withBodyFormat('json')->post('api/v1/ratings', [
            'nama'   => 'Duplikat',
            'rating' => 4,
        ]);
        $dup->assertStatus(409);

        $summary = $this->get('api/v1/ratings/summary');
        $summary->assertStatus(200);
        $json = json_decode((string) $summary->response()->getBody(), true);
        $this->assertSame(1, $json['data']['total']);
        $this->assertSame(5.0, (float) $json['data']['average']);
    }
}
