<?php

namespace App\Models;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table         = 'jabatan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'level', 'kode'];

    public function isInUse(int $id): bool
    {
        return $this->db->table('pengguna')->where('id_jabatan', $id)->countAllResults() > 0;
    }
}
