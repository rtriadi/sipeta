<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Web session authentication filter with active-status re-verification and JSON 401 support for AJAX.
 */
class FilterAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session    = session();
        $isLoggedIn = $session->get('log') === true && (int) $session->get('user_id') > 0;

        if ($isLoggedIn) {
            // Re-verify account is still active in database so deactivated users lose access immediately
            $db   = \Config\Database::connect();
            $user = $db->table('pengguna')
                ->select('pengguna.id, pengguna.status, pengguna.id_jabatan, jabatan.level AS jabatan_level')
                ->join('jabatan', 'jabatan.id = pengguna.id_jabatan', 'left')
                ->where('pengguna.id', (int) $session->get('user_id'))
                ->get()
                ->getRowArray();

            if ($user === null || (string) ($user['status'] ?? '0') !== '1') {
                $session->destroy();
                $isLoggedIn = false;
            } else {
                $jabatanId = (int) $user['id_jabatan'];
                $role      = sipeta_resolve_role($jabatanId, (int) ($user['jabatan_level'] ?? 0));
                $session->set([
                    'level' => $jabatanId,
                    'role'  => $role,
                ]);
            }
        }

        if (! $isLoggedIn) {
            if ($request instanceof IncomingRequest && ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json'))) {
                return sipeta_problem_response(
                    service('response'),
                    401,
                    'Unauthorized',
                    'Sesi login Anda telah berakhir. Silakan login kembali.',
                    'unauthorized',
                    '/' . ltrim($request->getUri()->getPath(), '/')
                );
            }

            return redirect()->to(base_url('auth'))->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
