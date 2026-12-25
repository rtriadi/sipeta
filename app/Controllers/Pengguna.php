<?php

namespace App\Controllers;

use App\Models\JabatanModel;
use App\Models\PangkatGolModel;
use App\Models\PenggunaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Pengguna extends BaseController
{
    private PenggunaModel $penggunaModel;
    private JabatanModel $jabatanModel;
    private PangkatGolModel $pangkatModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
        $this->jabatanModel  = new JabatanModel();
        $this->pangkatModel  = new PangkatGolModel();
    }

    public function index(): string
    {
        return view('administrator/database/pengguna/data', [
            'title'    => 'Manajemen Pengguna - SIPETA',
            'parent'   => 'Administrasi',
            'child'    => 'Pengguna',
            'pengguna' => $this->penggunaModel->getAllWithRelations(),
        ]);
    }

    public function create(): string
    {
        return view('administrator/database/pengguna/tambah', [
            'title'      => 'Tambah Pengguna - SIPETA',
            'parent'     => 'Administrasi',
            'child'      => 'Tambah Pengguna',
            'jabatan'    => $this->jabatanModel->orderBy('id', 'ASC')->findAll(),
            'pangkatgol' => $this->pangkatModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'nip'            => ['label' => 'NIP', 'rules' => ['required', 'string', 'max_length[50]', 'is_unique[pengguna.nip]']],
            'nama'           => ['label' => 'Nama Lengkap', 'rules' => ['required', 'string', 'max_length[255]']],
            'id_jabatan'     => ['label' => 'Jabatan', 'rules' => ['required', 'is_natural_no_zero']],
            'id_pangkat_gol' => ['label' => 'Pangkat / Golongan', 'rules' => ['required', 'is_natural_no_zero']],
            'username'       => ['label' => 'Username', 'rules' => ['required', 'alpha_numeric_punct', 'min_length[3]', 'max_length[100]', 'is_unique[pengguna.username]']],
            'password'       => ['label' => 'Password', 'rules' => ['required', 'string', 'min_length[8]', 'max_length[200]']],
            'status'         => ['label' => 'Status', 'rules' => ['required', 'in_list[0,1]']],
            'keterangan'     => ['label' => 'Keterangan', 'rules' => ['permit_empty', 'string', 'max_length[255]']],
            'foto'           => [
                'label' => 'Foto Profil',
                'rules' => ['permit_empty', 'max_size[foto,2048]', 'is_image[foto]', 'mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('pengguna/create'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $namaFoto = 'default.png';
        $foto     = $this->request->getFile('foto');
        if ($foto !== null && $foto->isValid() && ! $foto->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'foto';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $namaFoto = $foto->getRandomName();
            $foto->move($uploadDir, $namaFoto);
        }

        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;

        $this->penggunaModel->insert([
            'nip'            => trim((string) $this->request->getPost('nip')),
            'nama'           => trim((string) $this->request->getPost('nama')),
            'id_jabatan'     => (int) $this->request->getPost('id_jabatan'),
            'id_pangkat_gol' => (int) $this->request->getPost('id_pangkat_gol'),
            'username'       => trim((string) $this->request->getPost('username')),
            'password'       => password_hash((string) $this->request->getPost('password'), $algo),
            'foto'           => $namaFoto,
            'status'         => (string) $this->request->getPost('status'),
            'keterangan'     => trim((string) ($this->request->getPost('keterangan') ?? '')),
        ]);

        return redirect()->to(base_url('pengguna'))->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $user = $this->penggunaModel->findWithRelations($id);
        if ($user === null) {
            return redirect()->to(base_url('pengguna'))->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('administrator/database/pengguna/edit', [
            'title'      => 'Ubah Pengguna - SIPETA',
            'parent'     => 'Administrasi',
            'child'      => 'Ubah Pengguna',
            'pengguna'   => $user,
            'jabatan'    => $this->jabatanModel->orderBy('id', 'ASC')->findAll(),
            'pangkatgol' => $this->pangkatModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function update(): RedirectResponse
    {
        $id       = (int) $this->request->getPost('id');
        $existing = $this->penggunaModel->find($id);
        if ($id <= 0 || $existing === null) {
            return redirect()->to(base_url('pengguna'))->with('error', 'Data pengguna tidak ditemukan.');
        }

        // Strict array rules + integer-cast $id prevents CRITICAL-01 Validation Rule Injection
        $rules = [
            'nip'            => ['label' => 'NIP', 'rules' => ['required', 'string', 'max_length[50]', "is_unique[pengguna.nip,id,{$id}]"]],
            'nama'           => ['label' => 'Nama Lengkap', 'rules' => ['required', 'string', 'max_length[255]']],
            'id_jabatan'     => ['label' => 'Jabatan', 'rules' => ['required', 'is_natural_no_zero']],
            'id_pangkat_gol' => ['label' => 'Pangkat / Golongan', 'rules' => ['required', 'is_natural_no_zero']],
            'username'       => ['label' => 'Username', 'rules' => ['required', 'alpha_numeric_punct', 'min_length[3]', 'max_length[100]', "is_unique[pengguna.username,id,{$id}]"]],
            'password'       => ['label' => 'Password', 'rules' => ['permit_empty', 'string', 'min_length[8]', 'max_length[200]']],
            'status'         => ['label' => 'Status', 'rules' => ['required', 'in_list[0,1]']],
            'keterangan'     => ['label' => 'Keterangan', 'rules' => ['permit_empty', 'string', 'max_length[255]']],
            'foto'           => [
                'label' => 'Foto Profil',
                'rules' => ['permit_empty', 'max_size[foto,2048]', 'is_image[foto]', 'mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('pengguna/edit/' . $id))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Read previous photo strictly from DB record (fixes CRITICAL-02 Path Traversal)
        $oldPhoto = (string) ($existing['foto'] ?: 'default.png');
        $namaFoto = $oldPhoto;

        $foto = $this->request->getFile('foto');
        if ($foto !== null && $foto->isValid() && ! $foto->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'foto';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $namaFoto = $foto->getRandomName();
            $foto->move($uploadDir, $namaFoto);
            $this->safeDeletePhoto($oldPhoto);
        }

        $payload = [
            'nip'            => trim((string) $this->request->getPost('nip')),
            'nama'           => trim((string) $this->request->getPost('nama')),
            'id_jabatan'     => (int) $this->request->getPost('id_jabatan'),
            'id_pangkat_gol' => (int) $this->request->getPost('id_pangkat_gol'),
            'username'       => trim((string) $this->request->getPost('username')),
            'foto'           => $namaFoto,
            'status'         => (string) $this->request->getPost('status'),
            'keterangan'     => trim((string) ($this->request->getPost('keterangan') ?? '')),
        ];

        $newPassword = (string) ($this->request->getPost('password') ?? '');
        if ($newPassword !== '') {
            $algo                = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
            $payload['password'] = password_hash($newPassword, $algo);
        }

        $this->penggunaModel->update($id, $payload);

        return redirect()->to(base_url('pengguna'))->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.');
        }

        $existing = $this->penggunaModel->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('pengguna'))->with('error', 'Data pengguna tidak ditemukan.');
        }

        $this->penggunaModel->delete($id);
        $this->safeDeletePhoto((string) ($existing['foto'] ?? ''));

        return redirect()->to(base_url('pengguna'))->with('success', 'Data pengguna berhasil dihapus.');
    }

    private function safeDeletePhoto(string $filename): void
    {
        $base = basename(trim($filename));
        if ($base === '' || $base === 'default.png') {
            return;
        }

        $uploadDir = realpath(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'foto');
        if ($uploadDir === false) {
            return;
        }

        $candidate = realpath($uploadDir . DIRECTORY_SEPARATOR . $base);
        if ($candidate !== false && str_starts_with($candidate, $uploadDir . DIRECTORY_SEPARATOR) && is_file($candidate)) {
            @unlink($candidate);
        }
    }
}
