<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Handles secure authentication with Argon2id/Bcrypt password verification
 * and transparent lazy upgrade from legacy unsalted SHA-1 hashes.
 */
class ModelAuth extends Model
{
    protected $table         = 'pengguna';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['password'];

    /**
     * Find user by username (never pass password into SQL WHERE to prevent hash leaks in logs).
     *
     * @return array<string, mixed>|null
     */
    public function findByUsername(string $username): ?array
    {
        $row = $this->db->table('pengguna')
            ->select('pengguna.*, jabatan.nama AS nama_jabatan, jabatan.level AS jabatan_level, pangkat_gol.nama AS nama_pangkat')
            ->join('jabatan', 'jabatan.id = pengguna.id_jabatan', 'left')
            ->join('pangkat_gol', 'pangkat_gol.id = pengguna.id_pangkat_gol', 'left')
            ->where('pengguna.username', $username)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * Verify password against modern password_hash() OR legacy 40-char SHA-1,
     * transparently upgrading legacy SHA-1 hashes to modern Argon2id/Bcrypt on login.
     */
    public function verifyAndUpgradePassword(array $user, string $plainPassword): bool
    {
        $storedHash = (string) ($user['password'] ?? '');
        if ($storedHash === '') {
            return false;
        }

        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;

        // Modern hash check ($2y$, $argon2id$, etc.)
        if (str_starts_with($storedHash, '$')) {
            if (! password_verify($plainPassword, $storedHash)) {
                return false;
            }
            if (password_needs_rehash($storedHash, $algo)) {
                $this->update((int) $user['id'], ['password' => password_hash($plainPassword, $algo)]);
            }

            return true;
        }

        // Legacy 40-char hex SHA-1 migration path (constant-time compare)
        if (strlen($storedHash) === 40 && ctype_xdigit($storedHash)) {
            if (! hash_equals(strtolower($storedHash), sha1($plainPassword))) {
                return false;
            }
            // Transparently upgrade to modern salted hash in DB
            $this->update((int) $user['id'], ['password' => password_hash($plainPassword, $algo)]);

            return true;
        }

        return false;
    }
}
