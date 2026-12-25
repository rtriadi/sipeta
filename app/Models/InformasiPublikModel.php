<?php

namespace App\Models;

use CodeIgniter\Model;

class InformasiPublikModel extends Model
{
    public $db;
    public $builder;
    protected $table         = 'informasi_publik';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['tahun'];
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

    public function cariData($tahun)
    {
        $sql = $this->where(['tahun' => $tahun])->first();
        if ($sql) {
            return $this->db->table('informasi_publik_detail')
                ->where(['id_informasi_publik' => $sql['id']])
                ->get()->getResultArray();
        } else {
            return null;
        }
    }

    public function checkAlreadyExist($tahun, $bulan = null)
    {
        $sql1 = $this->where(['tahun' => $tahun])->first();
        if ($sql1) {
            if ($bulan != null) {
                $sql2 = $this->db->table('informasi_publik_detail')
                    ->where(['id_informasi_publik' => $sql1['id']])
                    ->where(['bulan' => $bulan])
                    ->get();
                if ($sql2->resultID->num_rows > 0) {
                    return 1;
                } else {
                    return 0;
                }
            } else {
                return 1; 
            }
        } else {
            return null;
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
