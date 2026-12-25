<?php

namespace App\Models;

use CodeIgniter\Model;

class PangkatGolModel extends Model
{
    protected $table         = 'pangkat_gol';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama'];

    public function isInUse(int $id): bool
    {
        return $this->db->table('pengguna')->where('id_pangkat_gol', $id)->countAllResults() > 0;
    }
}
