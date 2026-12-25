<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Server-side Role-Based Access Control (RBAC) filter for web & AJAX routes.
 * Usage in Routes: ['filter' => ['auth', 'role:admin']] or ['filter' => ['auth', 'role:admin,monitor']]
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session      = session();
        $currentRole  = (string) ($session->get('role') ?? '');
        $allowedRoles = is_array($arguments) ? array_map('strtolower', $arguments) : [];

        if ($allowedRoles === []) {
            return null;
        }

        if (! in_array(strtolower($currentRole), $allowedRoles, true)) {
            if ($request instanceof IncomingRequest && ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json'))) {
                return sipeta_problem_response(
                    service('response'),
                    403,
                    'Forbidden',
                    'Anda tidak memiliki hak akses untuk tindakan ini.',
                    'forbidden',
                    '/' . ltrim($request->getUri()->getPath(), '/')
                );
            }

            if ($currentRole === 'monitor') {
                return redirect()->to(base_url('monitoring'))
                    ->with('error', 'Akses ditolak: akun Anda hanya memiliki hak akses Monitoring.');
            }

            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', ['message' => 'Anda tidak memiliki hak akses ke halaman ini.']));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
