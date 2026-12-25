<?php

namespace App\Controllers;

use App\Models\RatingModel;

class Rating extends BaseController
{
    public function __construct()
    {
        $this->ratingModel = new RatingModel();
    }

    public function index()
    {
        $data = [
            'parent' => 'Rating',
            'child' => 'Rating',
            'rating' => $this->ratingModel->get(),
            'validation' => \Config\Services::validation(),
            'js' => ''
        ];
        return view('administrator/rating/v_rating', $data);
    }

    public function update()
    {
        $id = $this->request->getVar('id');
        if (!$this->validate([
            'ip' => [
                'rules' => "required|is_unique[rating.ip,id,$id]",
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ]
        ])) {
            return redirect()->to(site_url('rating'))->withInput();
        }

        $this->ratingModel->save([
            'id' => $id,
            'ip' => $this->request->getVar('ip'),
            'nama' => $this->request->getVar('nama'),
            'rating' => $this->request->getVar('rating'),
            'keterangan' => $this->request->getVar('keterangan')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(site_url('rating'));
    }

    public function delete($id)
    {
        $this->ratingModel->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(site_url('rating'));
    }
}
