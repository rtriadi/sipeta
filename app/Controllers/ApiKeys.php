<?php

namespace App\Controllers;

use App\Models\ApiKeyModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Admin-only management panel for Partner API Keys (X-API-Key).
 * Plaintext secrets are displayed exactly once on creation or rotation and stored solely as SHA-256 hashes.
 */
class ApiKeys extends BaseController
{
    private ApiKeyModel $model;

    public function __construct()
    {
        $this->model = new ApiKeyModel();
    }

    public function index(): string
    {
        $keys        = $this->model->listSafe();
        $activeCount = count(array_filter($keys, static fn (array $k): bool => (int) $k['is_active'] === 1));

        return view('administrator/database/apikeys/data', [
            'title'         => 'Manajemen API Keys - SIPETA',
            'parent'        => 'Administrasi',
            'child'         => 'API Keys',
            'keys'          => $keys,
            'totalKeys'     => count($keys),
            'activeKeys'    => $activeCount,
            'inactiveKeys'  => count($keys) - $activeCount,
            'newApiKey'     => session()->getFlashdata('new_api_key'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name' => [
                'label'  => 'Nama Aplikasi / Mitra',
                'rules'  => ['required', 'string', 'min_length[2]', 'max_length[120]'],
                'errors' => [
                    'required'   => 'Nama aplikasi atau mitra wajib diisi.',
                    'min_length' => 'Nama minimal 2 karakter.',
                ],
            ],
            'rate_limit_per_min' => [
                'label'  => 'Batas Permintaan per Menit',
                'rules'  => ['required', 'integer', 'greater_than_equal_to[60]', 'less_than_equal_to[10000]'],
                'errors' => [
                    'greater_than_equal_to' => 'Kuota minimal 60 permintaan/menit.',
                    'less_than_equal_to'    => 'Kuota maksimal 10.000 permintaan/menit.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('apikeys'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $issued = $this->model->createKey(
            (string) $this->request->getPost('name'),
            (int) $this->request->getPost('rate_limit_per_min')
        );

        return redirect()->to(base_url('apikeys'))
            ->with('success', 'API Key baru untuk "' . $issued['name'] . '" berhasil dibuat.')
            ->with('new_api_key', $issued);
    }

    public function update(): RedirectResponse
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0 || $this->model->find($id) === null) {
            return redirect()->to(base_url('apikeys'))->with('error', 'API Key tidak ditemukan.');
        }

        $rules = [
            'name'               => ['label' => 'Nama Aplikasi / Mitra', 'rules' => ['required', 'string', 'min_length[2]', 'max_length[120]']],
            'rate_limit_per_min' => ['label' => 'Batas Permintaan per Menit', 'rules' => ['required', 'integer', 'greater_than_equal_to[60]', 'less_than_equal_to[10000]']],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('apikeys'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'name'               => trim((string) $this->request->getPost('name')),
            'rate_limit_per_min' => (int) $this->request->getPost('rate_limit_per_min'),
        ]);

        return redirect()->to(base_url('apikeys'))->with('success', 'Pengaturan API Key berhasil diperbarui.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $existing = $this->model->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('apikeys'))->with('error', 'API Key tidak ditemukan.');
        }

        $newState = (int) $existing['is_active'] === 1 ? 0 : 1;
        $this->model->update($id, ['is_active' => $newState]);

        $statusLabel = $newState === 1 ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->to(base_url('apikeys'))
            ->with('success', 'API Key "' . $existing['name'] . '" berhasil ' . $statusLabel . '.');
    }

    public function rotate(int $id): RedirectResponse
    {
        $rotated = $this->model->rotateKey($id);
        if ($rotated === null) {
            return redirect()->to(base_url('apikeys'))->with('error', 'API Key tidak ditemukan.');
        }

        return redirect()->to(base_url('apikeys'))
            ->with('success', 'API Key "' . $rotated['name'] . '" berhasil diputar ulang. Kunci lama segera tidak berlaku.')
            ->with('new_api_key', $rotated);
    }

    public function delete(int $id): RedirectResponse
    {
        $existing = $this->model->find($id);
        if ($existing === null) {
            return redirect()->to(base_url('apikeys'))->with('error', 'API Key tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to(base_url('apikeys'))
            ->with('success', 'API Key "' . $existing['name'] . '" telah dihapus permanen.');
    }
}
