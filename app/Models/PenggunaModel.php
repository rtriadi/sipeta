<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table         = 'pengguna';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nip', 'nama', 'id_jabatan', 'id_pangkat_gol',
        'username', 'password', 'foto', 'status', 'keterangan',
    ];

    /**
     * Fetch all users with LEFT JOIN so deleting/changing lookup records never silently hides users.
     *
     * @return list<array<string, mixed>>
     */
    public function getAllWithRelations(): array
    {
        return $this->db->table('pengguna')
            ->select('pengguna.id, pengguna.nip, pengguna.nama, pengguna.id_jabatan, pengguna.id_pangkat_gol, pengguna.username, pengguna.foto, pengguna.status, pengguna.keterangan, pengguna.created_at, pengguna.updated_at, jabatan.nama AS nama_jabatan, jabatan.level AS jabatan_level, pangkat_gol.nama AS nama_pangkat')
            ->join('jabatan', 'jabatan.id = pengguna.id_jabatan', 'left')
            ->join('pangkat_gol', 'pangkat_gol.id = pengguna.id_pangkat_gol', 'left')
            ->orderBy('pengguna.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findWithRelations(int $id): ?array
    {
        $row = $this->db->table('pengguna')
            ->select('pengguna.id, pengguna.nip, pengguna.nama, pengguna.id_jabatan, pengguna.id_pangkat_gol, pengguna.username, pengguna.foto, pengguna.status, pengguna.keterangan, pengguna.created_at, pengguna.updated_at, jabatan.nama AS nama_jabatan, jabatan.level AS jabatan_level, pangkat_gol.nama AS nama_pangkat')
            ->join('jabatan', 'jabatan.id = pengguna.id_jabatan', 'left')
            ->join('pangkat_gol', 'pangkat_gol.id = pengguna.id_pangkat_gol', 'left')
            ->where('pengguna.id', $id)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }
}
