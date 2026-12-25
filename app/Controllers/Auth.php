<?php

namespace App\Controllers;

use  App\Models\ModelAuth;

class Auth extends BaseController
{
    public function __construct()
    {
        helper('form');
        $this->modelAuth = new ModelAuth();
    }

    public function index()
    {
        if(session()->get('log') == true) {
            return redirect()->to(site_url('home'));
        }
        
        $data = [
            'parent' => 'Login',
            'child' => 'Login',
            'js' => ''
        ];
        return view('v_login', $data);
    }

    public function cek_login()
    {
        if ($this->validate([
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi'
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} belum diisi'
                ]
            ],
        ])) {
            $username = $this->request->getPost('username');
            $password = sha1($this->request->getPost('password'));
            $cek_user = $this->modelAuth->login_user($username, $password);
            if ($cek_user) {
                if($cek_user['status'] == '1') {
                    session()->set([
                        'log' => true,
                        'nama' => $cek_user['nama'],
                        'username' => $cek_user['username'],
                        'foto' => $cek_user['foto'],
                        'level' => $cek_user['id_jabatan']
                    ]);
                    return redirect()->to(site_url('home'));
                } else {
                    session()->setFlashdata('pesan', 'Status akun anda tidak aktif, silahkan hubungi admin');
                    return redirect()->to(site_url('auth'));
                }
            } else {
                session()->setFlashdata('pesan', 'Login gagal, username atau password salah');
                return redirect()->to(site_url('auth'));
            }
        } else {
            session()->setFlashdata('errors', \Config\Services::validation()->getErrors());
            return redirect()->to(site_url('auth'));
        }
    }

    public function logout()
    {
        session()->remove(['log', 'nama', 'username', 'foto', 'level']);
        session()->setFlashdata('success', 'Logout berhasil');
        return redirect()->to(site_url('auth'));
    }
}
