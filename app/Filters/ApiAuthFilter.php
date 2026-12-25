<?php

namespace App\Filters;

use App\Libraries\ApiAuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Stateless Bearer Token authentication & RBAC filter for /api/v1/* protected endpoints.
 * Usage: 'api_auth' or 'api_auth:admin' or 'api_auth:admin,monitor'
 */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        ApiAuthContext::clear();
        $instance = '/' . ltrim($request->getUri()->getPath(), '/');

        $authHeader = $request->getHeaderLine('Authorization');
        if ($authHeader === '' && isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = (string) $_SERVER['HTTP_AUTHORIZATION'];
        }

        if (! preg_match('/^\s*Bearer\s+([A-Za-z0-9\-_\.=]+)\s*$/i', $authHeader, $matches)) {
            return sipeta_problem_response(
                service('response'),
                401,
                'Unauthorized',
                'Header Authorization dengan skema Bearer token wajib disertakan.',
                'unauthorized',
                $instance
            )->setHeader('WWW-Authenticate', 'Bearer realm="SIPETA API"');
        }

        $plainToken = $matches[1];
        $tokenHash  = hash('sha256', $plainToken);

        $db    = \Config\Database::connect();
        $token = $db->table('api_tokens')
            ->where('token_hash', $tokenHash)
            ->where('revoked_at', null)
            ->get()
            ->getRowArray();

        if ($token === null) {
            return sipeta_problem_response(
                service('response'),
                401,
                'Unauthorized',
                'Bearer token tidak valid atau telah dicabut.',
                'invalid-token',
                $instance
            )->setHeader('WWW-Authenticate', 'Bearer realm="SIPETA API", error="invalid_token"');
        }

        if (! empty($token['expires_at']) && strtotime((string) $token['expires_at']) <= time()) {
            return sipeta_problem_response(
                service('response'),
                401,
                'Unauthorized',
                'Bearer token telah kedaluwarsa. Silakan login ulang untuk mendapatkan token baru.',
                'token-expired',
                $instance
            )->setHeader('WWW-Authenticate', 'Bearer realm="SIPETA API", error="invalid_token"');
        }

        $user = $db->table('pengguna')
            ->select('pengguna.id, pengguna.nip, pengguna.nama, pengguna.username, pengguna.id_jabatan, pengguna.id_pangkat_gol, pengguna.foto, pengguna.status, jabatan.nama AS nama_jabatan, jabatan.level AS jabatan_level, pangkat_gol.nama AS nama_pangkat')
            ->join('jabatan', 'jabatan.id = pengguna.id_jabatan', 'left')
            ->join('pangkat_gol', 'pangkat_gol.id = pengguna.id_pangkat_gol', 'left')
            ->where('pengguna.id', (int) $token['user_id'])
            ->get()
            ->getRowArray();

        if ($user === null || (string) ($user['status'] ?? '0') !== '1') {
            return sipeta_problem_response(
                service('response'),
                401,
                'Unauthorized',
                'Akun pengguna tidak ditemukan atau sudah dinonaktifkan.',
                'account-inactive',
                $instance
            );
        }

        $user['role'] = sipeta_resolve_role((int) $user['id_jabatan'], (int) ($user['jabatan_level'] ?? 0));

        $allowedRoles = is_array($arguments) ? array_map('strtolower', $arguments) : [];
        if ($allowedRoles !== [] && ! in_array($user['role'], $allowedRoles, true)) {
            return sipeta_problem_response(
                service('response'),
                403,
                'Forbidden',
                'Peran akun Anda tidak memiliki izin untuk mengakses endpoint ini.',
                'forbidden',
                $instance
            );
        }

        // Touch last_used_at without failing the request
        try {
            $db->table('api_tokens')
                ->where('id', (int) $token['id'])
                ->update(['last_used_at' => date('Y-m-d H:i:s')]);
        } catch (\Throwable) {
            // Non-critical telemetry update
        }

        ApiAuthContext::set($user, (int) $token['id']);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        ApiAuthContext::clear();

        return null;
    }
}
