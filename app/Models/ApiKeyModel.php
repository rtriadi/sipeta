<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiKeyModel extends Model
{
    protected $table         = 'api_keys';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'key_prefix', 'key_hash', 'rate_limit_per_min', 'is_active', 'last_used_at'];

    /**
     * Create a new API key storing ONLY its SHA-256 hash and returning the plaintext once.
     *
     * @return array{id: int, name: string, key_prefix: string, plain_key: string, rate_limit_per_min: int}
     */
    public function createKey(string $name, int $rateLimitPerMin = 300): array
    {
        $plainKey  = 'spk_' . bin2hex(random_bytes(24));
        $keyPrefix = substr($plainKey, 0, 12);
        $cleanName = mb_substr(trim($name), 0, 120);
        $quota     = max(60, min(10000, $rateLimitPerMin));

        $id = (int) $this->insert([
            'name'               => $cleanName,
            'key_prefix'         => $keyPrefix,
            'key_hash'           => hash('sha256', $plainKey),
            'rate_limit_per_min' => $quota,
            'is_active'          => 1,
        ], true);

        return [
            'id'                 => $id,
            'name'               => $cleanName,
            'key_prefix'         => $keyPrefix,
            'plain_key'          => $plainKey,
            'rate_limit_per_min' => $quota,
        ];
    }

    /**
     * Rotate an existing API key: replaces hash with a brand-new random secret, invalidating the old one immediately.
     *
     * @return array{id: int, name: string, key_prefix: string, plain_key: string, rate_limit_per_min: int}|null
     */
    public function rotateKey(int $id): ?array
    {
        $existing = $this->find($id);
        if ($existing === null) {
            return null;
        }

        $plainKey  = 'spk_' . bin2hex(random_bytes(24));
        $keyPrefix = substr($plainKey, 0, 12);

        $this->update($id, [
            'key_prefix' => $keyPrefix,
            'key_hash'   => hash('sha256', $plainKey),
        ]);

        return [
            'id'                 => $id,
            'name'               => (string) $existing['name'],
            'key_prefix'         => $keyPrefix,
            'plain_key'          => $plainKey,
            'rate_limit_per_min' => (int) $existing['rate_limit_per_min'],
        ];
    }

    /**
     * Return safe list of API keys without exposing key_hash.
     *
     * @return list<array<string, mixed>>
     */
    public function listSafe(): array
    {
        return $this->select('id, name, key_prefix, rate_limit_per_min, is_active, last_used_at, created_at, updated_at')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findSafe(int $id): ?array
    {
        $row = $this->select('id, name, key_prefix, rate_limit_per_min, is_active, last_used_at, created_at, updated_at')
            ->find($id);

        return is_array($row) ? $row : null;
    }
}
