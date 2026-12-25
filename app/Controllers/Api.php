<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ApiModel;

class Api extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $kode = $this->request->getGet('kode');
        $tahun = $this->request->getGet('tahun');
        $model = new ApiModel();
        $data = $model->getAll($kode, $tahun);
        return $this->respond($data, 200);
    }
}
