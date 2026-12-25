<?php

namespace App\Models;

use CodeIgniter\Model;

class RealisasiPnbpModel extends Model
{
    public $db;
    public $builder;
    protected $table      = 'realisasi_pnbp';
    protected $primaryKey = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['semester', 'tahun'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function get($id = false)
    {
        if ($id == false) {
            return $this->findAll();
        } else {
            return $this->where(['id' => $id])->first();
        }
    }

    public function cariData($semester, $tahun)
    {
        return $this->where(['semester' => $semester, 'tahun' => $tahun])->get();
    }

    public function checkAlreadyExist($bulan, $tahun)
    {
        $smt1 = array(1, 2, 3, 4, 5, 6);
        $smt2 = array(7, 8, 9, 10, 11, 12);
        if (in_array($bulan, $smt1)) {
            $semester = 'Semester I';
        } elseif (in_array($bulan, $smt2)) {
            $semester = 'Semester II';
        } else {
            $semester = $bulan;
        }
        return $this->where(['semester' => $semester, 'tahun' => $tahun])->get();
    }

    protected function _get_datatables_query($table, $column_order, $column_search, $order)
    {
        $this->builder = $this->db->table($table);
        $i = 0;
        foreach ($column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->builder->groupStart();
                    $this->builder->like($item, $_POST['search']['value']);
                } else {
                    $this->builder->orLike($item, $_POST['search']['value']);
                }
                if (count($column_search) - 1 == $i)
                    $this->builder->groupEnd();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->builder->orderBy($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($order)) {
            $order = $order;
            $this->builder->orderBy(key($order), $order[key($order)]);
        }
    }

    public function get_datatables($table, $column_order, $column_search, $order, $data = '')
    {
        $this->_get_datatables_query($table, $column_order, $column_search, $order);
        if ($_POST['length'] != -1)
            $this->builder->limit($_POST['length'], $_POST['start']);
        if ($data) {
            $this->builder->where($data);
        }
        $query = $this->builder->get();
        return $query->getResult();
    }

    public function count_filtered($table, $column_order, $column_search, $order, $data = '')
    {
        $this->_get_datatables_query($table, $column_order, $column_search, $order);
        if ($data) {
            $this->builder->where($data);
        }
        $this->builder->get();
        return $this->builder->countAll();
    }

    public function count_all($table, $data = '')
    {
        if ($data) {
            $this->builder->where($data);
        }
        $this->builder->from($table);
        return $this->builder->countAll();
    }
}
