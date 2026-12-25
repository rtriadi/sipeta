<?php

namespace App\Controllers;

use App\Models\ModelAuth;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    private ModelAuth $modelAuth;

    public function __construct()
    {
        $this->modelAuth = new ModelAuth();
    }

    public function index(): string|RedirectResponse
    {
        if (session()->get('log') === true) {
            return redirect()->to(
                session()->get('role') === 'monitor' ? base_url('monitoring') : base_url('dipa')
            );
        }

        return view('v_login', [
            'title' => 'Masuk ke SIPETA',
        ]);
    }

    public function cek_login(): RedirectResponse
    {
        // Brute-force rate limit: 5 attempts per minute per IP
        if (ENVIRONMENT !== 'testing') {
            $throttler = service('throttler');
            $key       = 'web_login_' . md5($this->request->getIPAddress());
            if ($throttler->check($key, 5, 60) === false) {
                $wait = max(1, $throttler->getTokenTime());

                return redirect()->to(base_url('auth'))
                    ->withInput()
                    ->with('error', "Terlalu banyak percobaan login. Silakan tunggu {$wait} detik lalu coba lagi.");
            }
        }

        $rules = [
            'username' => [
                'label'  => 'Username',
                'rules'  => ['required', 'string', 'max_length[100]'],
                'errors' => ['required' => 'Username wajib diisi.'],
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => ['required', 'string', 'max_length[200]'],
                'errors' => ['required' => 'Password wajib diisi.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('auth'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = $this->modelAuth->findByUsername($username);

        // Single generic message prevents username and active-status enumeration
        if (
            $user === null
            || (string) ($user['status'] ?? '0') !== '1'
            || ! $this->modelAuth->verifyAndUpgradePassword($user, $password)
        ) {
            return redirect()->to(base_url('auth'))
                ->withInput()
                ->with('error', 'Username atau password salah, atau akun tidak aktif.');
        }

        $session = session();
        $session->regenerate(true);

        $jabatanId = (int) $user['id_jabatan'];
        $role      = sipeta_resolve_role($jabatanId, (int) ($user['jabatan_level'] ?? 0));

        $session->set([
            'log'      => true,
            'user_id'  => (int) $user['id'],
            'nama'     => (string) $user['nama'],
            'username' => (string) $user['username'],
            'foto'     => (string) ($user['foto'] ?: 'default.png'),
            'jabatan'  => (string) ($user['nama_jabatan'] ?? ''),
            'pangkat'  => (string) ($user['nama_pangkat'] ?? ''),
            'level'    => $jabatanId,
            'role'     => $role,
        ]);

        $target = $role === 'monitor' ? base_url('monitoring') : base_url('dipa');

        return redirect()->to($target)->with('success', 'Selamat datang kembali, ' . $user['nama'] . '.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(base_url('auth'))->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
