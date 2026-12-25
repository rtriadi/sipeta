<?php

namespace App\Controllers\Api\V1;

use App\Libraries\ApiAuthContext;
use App\Models\ApiTokenModel;
use App\Models\ModelAuth;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseApiController
{
    public function login(): ResponseInterface
    {
        if (ENVIRONMENT !== 'testing') {
            $throttler = service('throttler');
            $key       = 'api_login_' . md5($this->request->getIPAddress());
            if ($throttler->check($key, 5, 60) === false) {
                $wait = max(1, $throttler->getTokenTime());

                return $this->respondProblem(
                    429,
                    'Too Many Requests',
                    "Terlalu banyak percobaan login. Silakan coba lagi setelah {$wait} detik.",
                    'rate-limit-exceeded'
                )->setHeader('Retry-After', (string) $wait);
            }
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Body JSON tidak valid.', 'invalid-json');
        }

        $username   = trim((string) ($payload['username'] ?? ''));
        $password   = (string) ($payload['password'] ?? '');
        $deviceName = trim((string) ($payload['device_name'] ?? 'api-client'));

        $errors = [];
        if ($username === '') {
            $errors['username'] = 'Username wajib diisi.';
        }
        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        }
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Kredensial login belum lengkap.', 'validation-failed', $errors);
        }

        $authModel = new ModelAuth();
        $user      = $authModel->findByUsername($username);

        if (
            $user === null
            || (string) ($user['status'] ?? '0') !== '1'
            || ! $authModel->verifyAndUpgradePassword($user, $password)
        ) {
            return $this->respondProblem(
                401,
                'Unauthorized',
                'Username atau password salah, atau akun tidak aktif.',
                'invalid-credentials'
            );
        }

        $tokenModel = new ApiTokenModel();
        $issued     = $tokenModel->issueToken((int) $user['id'], $deviceName !== '' ? $deviceName : 'api-client', 86400);
        $role       = sipeta_resolve_role((int) $user['id_jabatan'], (int) ($user['jabatan_level'] ?? 0));

        return $this->respondItem([
            'token_type'   => 'Bearer',
            'access_token' => $issued['plain_token'],
            'expires_at'   => $issued['expires_at'],
            'user'         => [
                'id'       => (int) $user['id'],
                'nip'      => (string) $user['nip'],
                'nama'     => (string) $user['nama'],
                'username' => (string) $user['username'],
                'jabatan'  => (string) ($user['nama_jabatan'] ?? ''),
                'pangkat'  => (string) ($user['nama_pangkat'] ?? ''),
                'role'     => $role,
            ],
        ], 200);
    }

    public function me(): ResponseInterface
    {
        $user = ApiAuthContext::user();
        if ($user === null) {
            return $this->respondProblem(401, 'Unauthorized', 'Autentikasi diperlukan.', 'unauthorized');
        }

        return $this->respondItem([
            'id'       => (int) $user['id'],
            'nip'      => (string) $user['nip'],
            'nama'     => (string) $user['nama'],
            'username' => (string) $user['username'],
            'jabatan'  => (string) ($user['nama_jabatan'] ?? ''),
            'pangkat'  => (string) ($user['nama_pangkat'] ?? ''),
            'role'     => (string) $user['role'],
            'status'   => (string) $user['status'],
        ]);
    }

    public function logout(): ResponseInterface
    {
        $tokenId = ApiAuthContext::tokenId();
        if ($tokenId !== null) {
            (new ApiTokenModel())->revokeToken($tokenId);
        }

        return $this->respondNoContent();
    }
}
