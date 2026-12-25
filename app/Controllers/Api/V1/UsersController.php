<?php

namespace App\Controllers\Api\V1;

use App\Libraries\ApiAuthContext;
use App\Models\JabatanModel;
use App\Models\PangkatGolModel;
use App\Models\PenggunaModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Admin-only Users, Jabatan & Pangkat/Golongan API controller.
 * Strict DTO projection guarantees password hashes are NEVER serialized.
 */
class UsersController extends BaseApiController
{
    private PenggunaModel $model;

    public function __construct()
    {
        $this->model = new PenggunaModel();
    }

    public function index(): ResponseInterface
    {
        $rows = array_map([$this, 'toDto'], $this->model->getAllWithRelations());

        return $this->respondCollection($rows, [
            'page'        => 1,
            'per_page'    => max(1, count($rows)),
            'total'       => count($rows),
            'total_pages' => count($rows) > 0 ? 1 : 0,
        ], false);
    }

    public function show(int $id): ResponseInterface
    {
        $row = $this->model->findWithRelations($id);
        if ($row === null) {
            return $this->respondProblem(404, 'Not Found', "Pengguna dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        return $this->respondItem($this->toDto($row));
    }

    public function delete(int $id): ResponseInterface
    {
        $current = ApiAuthContext::user();
        if ($current !== null && (int) $current['id'] === $id) {
            return $this->respondProblem(409, 'Conflict', 'Anda tidak dapat menghapus akun Anda sendiri.', 'self-delete-forbidden');
        }

        if ($this->model->find($id) === null) {
            return $this->respondProblem(404, 'Not Found', "Pengguna dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $this->model->delete($id);

        return $this->respondNoContent();
    }

    public function jabatan(): ResponseInterface
    {
        $rows = (new JabatanModel())->orderBy('id', 'ASC')->findAll();

        return $this->respondItem(['items' => $rows]);
    }

    public function pangkatGol(): ResponseInterface
    {
        $rows = (new PangkatGolModel())->orderBy('id', 'ASC')->findAll();

        return $this->respondItem(['items' => $rows]);
    }

    /**
     * Explicit allowlist DTO — password hash is strictly excluded.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function toDto(array $row): array
    {
        return [
            'id'             => (int) $row['id'],
            'nip'            => (string) $row['nip'],
            'nama'           => (string) $row['nama'],
            'username'       => (string) $row['username'],
            'id_jabatan'     => (int) $row['id_jabatan'],
            'nama_jabatan'   => (string) ($row['nama_jabatan'] ?? ''),
            'id_pangkat_gol' => (int) $row['id_pangkat_gol'],
            'nama_pangkat'   => (string) ($row['nama_pangkat'] ?? ''),
            'role'           => sipeta_resolve_role((int) $row['id_jabatan'], (int) ($row['jabatan_level'] ?? 0)),
            'status'         => (string) $row['status'] === '1' ? 'active' : 'inactive',
            'keterangan'     => (string) ($row['keterangan'] ?? ''),
            'created_at'     => $row['created_at'] ?? null,
            'updated_at'     => $row['updated_at'] ?? null,
        ];
    }
}
