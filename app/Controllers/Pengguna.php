<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\JabatanModel;
use App\Models\PangkatGolModel;

class Pengguna extends BaseController
{
    public function __construct()
    {
        $this->modelPengguna = new PenggunaModel();
        $this->modelJabatan = new JabatanModel();
        $this->modelPangkatGol = new PangkatGolModel();
    }

    public function index()
    {
        $data = [
            'parent' => 'Database',
            'child' => 'Pengguna',
            'pengguna' => $this->modelPengguna->get(),
            'js' => ''
        ];
        return view('administrator/database/pengguna/data', $data);
    }

    public function create()
    {
        $data = [
            'parent' => 'Database',
            'child' => 'Pengguna',
            'jabatan' => $this->modelJabatan->get(),
            'pangkatgol' => $this->modelPangkatGol->get(),
            'validation' => \Config\Services::validation(),
            'js' => ''
        ];
        return view('administrator/database/pengguna/tambah', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'nip' => [
                'rules' => 'required|is_unique[pengguna.nip]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'id_jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'id_pangkat_gol' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'username' => [
                'rules' => 'required|is_unique[pengguna.username]',
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'foto' => [
                'rules' => 'max_size[foto,1024]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran gambar terlalu besar.',
                    'is_image' => 'Yang anda pilih bukan gambar.',
                    'mime_in' => 'Yang anda pilih bukan gambar.'
                ]
            ],
            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ]
        ])) {
            return redirect()->to(site_url('pengguna/create'))->withInput();
        }
        $foto = $this->request->getFile('foto');
        if ($foto->getError() == 4) {
            $namaFoto = 'default.png';
        } else {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/foto', $namaFoto);
        }
        $this->modelPengguna->save([
            'nip' => $this->request->getPost('nip'),
            'nama' => $this->request->getPost('nama'),
            'id_jabatan' => $this->request->getPost('id_jabatan'),
            'id_pangkat_gol' => $this->request->getPost('id_pangkat_gol'),
            'username' => $this->request->getPost('username'),
            'password' => sha1($this->request->getPost('password')),
            'foto' => $namaFoto,
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan')
        ]);
        session()->setFlashdata('pesan', 'Data berhasil ditambahkan');
        return redirect()->to(site_url('pengguna'));
    }

    public function edit($id)
    {
        $data = [
            'parent' => 'Database',
            'child' => 'Pengguna',
            'pengguna' => $this->modelPengguna->get($id),
            'jabatan' => $this->modelJabatan->get(),
            'pangkatgol' => $this->modelPangkatGol->get(),
            'validation' => \Config\Services::validation(),
            'js' => ''
        ];
        return view('administrator/database/pengguna/edit', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        if (!$this->validate([
            'nip' => [
                'rules' => "required|is_unique[pengguna.nip,id,$id]",
                'errors' => [
                    'required' => '{field} harus diisi',
                    'is_unique' => '{field} sudah terdaftar'
                ]
            ],
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'id_jabatan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'id_pangkat_gol' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ],
            'foto' => [
                'rules' => 'max_size[foto,1024]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran gambar terlalu besar.',
                    'is_image' => 'Yang anda pilih bukan gambar.',
                    'mime_in' => 'Yang anda pilih bukan gambar.'
                ]
            ],
            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi',
                ]
            ]
        ])) {
            return redirect()->to(site_url('pengguna/edit/' . $id))->withInput();
        }
        $foto = $this->request->getFile('foto');
        if ($foto->getError() == 4) {
            $namaFoto = $this->request->getVar('fotoLama');
        } else {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads/foto', $namaFoto);
            if ($this->request->getVar('fotoLama') != 'default.png') {
                unlink('uploads/foto/' . $this->request->getVar('fotoLama'));
            }
        }
        $data = [
            'id' => $id,
            'nip' => $this->request->getPost('nip'),
            'nama' => $this->request->getPost('nama'),
            'id_jabatan' => $this->request->getPost('id_jabatan'),
            'id_pangkat_gol' => $this->request->getPost('id_pangkat_gol'),
            'username' => $this->request->getPost('username'),
            'foto' => $namaFoto,
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];
        $this->request->getPost('password') != null ? $data['password'] = sha1($this->request->getPost('password')) : null;
        $this->modelPengguna->save($data);
        session()->setFlashdata('pesan', 'Data berhasil diubah');
        return redirect()->to(site_url('pengguna'));
    }

    public function destroy($id)
    {
        $this->modelPengguna->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to(site_url('pengguna'));
    }
}
