<?php

namespace App\Controllers\Api\V1;

use App\Models\ApiKeyModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Admin-only REST API v1 endpoints for managing partner API keys.
 * Plaintext secrets are returned solely on creation and rotation; key_hash is never exposed.
 */
class ApiKeysController extends BaseApiController
{
    private ApiKeyModel $model;

    public function __construct()
    {
        $this->model = new ApiKeyModel();
    }

    public function index(): ResponseInterface
    {
        $rows = array_map([$this, 'toDto'], $this->model->listSafe());

        return $this->respondCollection($rows, [
            'page'        => 1,
            'per_page'    => max(1, count($rows)),
            'total'       => count($rows),
            'total_pages' => count($rows) > 0 ? 1 : 0,
        ], false);
    }

    public function create(): ResponseInterface
    {
        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Body JSON tidak valid.', 'invalid-json');
        }

        $name  = trim((string) ($payload['name'] ?? ''));
        $quota = $payload['rate_limit_per_min'] ?? 300;

        $errors = [];
        if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors['name'] = 'Nama mitra wajib diisi (2 sampai 120 karakter).';
        }
        if (! is_numeric($quota) || (int) $quota < 60 || (int) $quota > 10000) {
            $errors['rate_limit_per_min'] = 'Kuota harus antara 60 dan 10000 permintaan/menit.';
        }
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data API Key tidak valid.', 'validation-failed', $errors);
        }

        $issued = $this->model->createKey($name, (int) $quota);
        $record = $this->model->findSafe($issued['id']);
        $dto    = $record !== null ? $this->toDto($record) : ['id' => $issued['id']];
        $dto['plain_key'] = $issued['plain_key'];

        return $this->respondCreated($dto, base_url('api/v1/api-keys/' . $issued['id']));
    }

    public function update(int $id): ResponseInterface
    {
        $existing = $this->model->findSafe($id);
        if ($existing === null) {
            return $this->respondProblem(404, 'Not Found', "API Key dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Body JSON tidak valid.', 'invalid-json');
        }

        $update = [];
        $errors = [];

        if (array_key_exists('name', $payload)) {
            $name = trim((string) $payload['name']);
            if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
                $errors['name'] = 'Nama mitra wajib diisi (2 sampai 120 karakter).';
            } else {
                $update['name'] = $name;
            }
        }
        if (array_key_exists('rate_limit_per_min', $payload)) {
            $quota = $payload['rate_limit_per_min'];
            if (! is_numeric($quota) || (int) $quota < 60 || (int) $quota > 10000) {
                $errors['rate_limit_per_min'] = 'Kuota harus antara 60 dan 10000 permintaan/menit.';
            } else {
                $update['rate_limit_per_min'] = (int) $quota;
            }
        }
        if (array_key_exists('is_active', $payload)) {
            $update['is_active'] = filter_var($payload['is_active'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        }

        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data pembaruan API Key tidak valid.', 'validation-failed', $errors);
        }
        if ($update === []) {
            return $this->respondProblem(422, 'Validation Failed', 'Tidak ada field yang diperbarui.', 'validation-failed');
        }

        $this->model->update($id, $update);
        $updated = $this->model->findSafe($id) ?? $existing;

        return $this->respondItem($this->toDto($updated));
    }

    public function rotate(int $id): ResponseInterface
    {
        $rotated = $this->model->rotateKey($id);
        if ($rotated === null) {
            return $this->respondProblem(404, 'Not Found', "API Key dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $record           = $this->model->findSafe($id) ?? [];
        $dto              = $this->toDto($record);
        $dto['plain_key'] = $rotated['plain_key'];

        return $this->respondItem($dto);
    }

    public function delete(int $id): ResponseInterface
    {
        if ($this->model->find($id) === null) {
            return $this->respondProblem(404, 'Not Found', "API Key dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $this->model->delete($id);

        return $this->respondNoContent();
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function toDto(array $row): array
    {
        return [
            'id'                 => (int) ($row['id'] ?? 0),
            'name'               => (string) ($row['name'] ?? ''),
            'key_prefix'         => (string) ($row['key_prefix'] ?? ''),
            'rate_limit_per_min' => (int) ($row['rate_limit_per_min'] ?? 300),
            'is_active'          => (int) ($row['is_active'] ?? 0) === 1,
            'last_used_at'       => $row['last_used_at'] ?? null,
            'created_at'         => $row['created_at'] ?? null,
            'updated_at'         => $row['updated_at'] ?? null,
        ];
    }
}
