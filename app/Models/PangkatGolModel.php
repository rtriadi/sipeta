<?php

namespace App\Models;

use CodeIgniter\Model;

class PangkatGolModel extends Model
{
    protected $table = 'pangkat_gol';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama'];

    public function get($id = false)
    {
        if ($id == false) {
            return $this->findAll();
        }
        return $this->where(['id' => $id])->first();
    }
}
