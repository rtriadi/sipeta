<?php

namespace App\Models;

use CodeIgniter\Model;

class RealisasiAnggaranModel extends Model
{
    public $db;
    public $builder;
    protected $table      = 'realisasi_anggaran';
    protected $primaryKey = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['bulan', 'tahun', 'satuan_kerja', 'k_l', 'unit_organisasi'];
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

    public function cariData($bulan, $tahun)
    {
        return $this->where(['bulan' => $bulan, 'tahun' => $tahun])->get();
        /* return $this->db->table('realisasi_anggaran')
        ->select('*')
        ->join('realisasi_anggaran_detail', 'realisasi_anggaran_detail.id_realisasi_anggaran = realisasi_anggaran.id')
        ->where(['realisasi_anggaran.bulan' => $bulan, 'realisasi_anggaran.tahun' => $tahun])
        ->get()
        ->getResultArray(); */
    }
    
    public function checkAlreadyExist($bulan, $tahun, $satuan_kerja, $k_l, $unit_organisasi)
    {
        if(($satuan_kerja == NULL) && ($k_l == NULL) && ($unit_organisasi == NULL)) {
            return $this->where(['bulan' => $bulan, 'tahun' => $tahun])->get();
        } else {
            return $this->where(['bulan' => $bulan, 'tahun' => $tahun, 'satuan_kerja' => $satuan_kerja, 'k_l' => $k_l, 'unit_organisasi' => $unit_organisasi])->get();
        }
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
