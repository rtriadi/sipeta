<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiTokenModel extends Model
{
    protected $table         = 'api_tokens';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'name', 'token_hash', 'abilities', 'last_used_at', 'expires_at', 'revoked_at'];

    /**
     * Issue a new cryptographically random Bearer token and store only its SHA-256 hash.
     *
     * @return array{plain_token: string, expires_at: string, token_id: int}
     */
    public function issueToken(int $userId, string $name = 'api-client', int $ttlSeconds = 86400): array
    {
        $plain     = 'spt_' . bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + $ttlSeconds);

        $tokenId = (int) $this->insert([
            'user_id'    => $userId,
            'name'       => mb_substr($name, 0, 120),
            'token_hash' => hash('sha256', $plain),
            'abilities'  => '*',
            'expires_at' => $expiresAt,
        ], true);

        return [
            'plain_token' => $plain,
            'expires_at'  => $expiresAt,
            'token_id'    => $tokenId,
        ];
    }

    public function revokeToken(int $tokenId): bool
    {
        return (bool) $this->update($tokenId, ['revoked_at' => date('Y-m-d H:i:s')]);
    }
}
