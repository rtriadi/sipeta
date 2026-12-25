<?php

namespace App\Models;

use CodeIgniter\Model;

class RatingModel extends Model
{
    protected $table = 'rating';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['ip', 'nama', 'rating', 'keterangan'];

    public function get($id = false)
    {
        if ($id == false) {
            return $this->findAll();
        }
        return $this->where(['id' => $id])->first();
    }
}
