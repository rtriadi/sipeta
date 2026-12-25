<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeModel extends Model
{
    protected $table = 'rating';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['ip', 'nama', 'rating', 'keterangan'];

    public function get1()
    {
        return $this->db->table('rating')
            ->select('COUNT(id) as r1')
            ->where('rating', '1')
            ->get()->getRowArray();
    }
    
    public function get2()
    {
        return $this->db->table('rating')
            ->select('COUNT(id) as r2')
            ->where('rating', '2')
            ->get()->getRowArray();
    }

    public function get3()
    {
        return $this->db->table('rating')
            ->select('COUNT(id) as r3')
            ->where('rating', '3')
            ->get()->getRowArray();
    }

    public function get4()
    {
        return $this->db->table('rating')
            ->select('COUNT(id) as r4')
            ->where('rating', '4')
            ->get()->getRowArray();
    }

    public function get5()
    {
        return $this->db->table('rating')
            ->select('COUNT(id) as r5')
            ->where('rating', '5')
            ->get()->getRowArray();
    }
}
