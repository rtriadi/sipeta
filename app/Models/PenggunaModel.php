<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nip', 'nama', 'id_jabatan', 'id_pangkat_gol', 'username', 'password', 'foto', 'status', 'keterangan'];

    public function get($id = false)
    {
        if ($id == false) {
            return $this->db->table('pengguna')
                ->select('pengguna.*, jabatan.nama as jabatan, jabatan.level, pangkat_gol.nama as pangkat_gol')
                ->join('jabatan', 'jabatan.id = pengguna.id_jabatan')
                ->join('pangkat_gol', 'pangkat_gol.id = pengguna.id_pangkat_gol')
                ->get()
                ->getResultArray();
        }
        return $this->where(['id' => $id])->first();
    }
}
