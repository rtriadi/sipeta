<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiModel extends Model
{
    public function getAll($kode, $tahun)
    {
        if ($kode == 'asetinventaris') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('aset_inventaris')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('aset_inventaris')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'calk') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('calk')
                    ->join('calk_detail', 'calk_detail.id_calk = calk.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('calk')
                    ->join('calk_detail', 'calk_detail.id_calk = calk.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'dipa') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('dipa')
                    ->join('dipa_detail', 'dipa_detail.id_dipa = dipa.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('dipa')
                    ->join('dipa_detail', 'dipa_detail.id_dipa = dipa.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'keuangan') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('keuangan')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('keuangan')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'biaya_perkara') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('biaya_perkara')
                    ->join('biaya_perkara_detail', 'biaya_perkara_detail.id_biaya_perkara = biaya_perkara.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('biaya_perkara')
                    ->join('biaya_perkara_detail', 'biaya_perkara_detail.id_biaya_perkara = biaya_perkara.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'lhkasn') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('lhkasn')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('lhkasn')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'lhkpn') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('lhkpn')
                    ->join('lhkpn_detail', 'lhkpn_detail.id_lhkpn = lhkpn.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('lhkpn')
                    ->join('lhkpn_detail', 'lhkpn_detail.id_lhkpn = lhkpn.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'lkjip') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('lkjip')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('lkjip')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'neraca') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('neraca')
                    ->join('neraca_detail', 'neraca_detail.id_neraca = neraca.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('neraca')
                    ->join('neraca_detail', 'neraca_detail.id_neraca = neraca.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'pengaduan') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('pengaduan')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('pengaduan')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'informasi_publik') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('informasi_publik')
                    ->join('informasi_publik_detail', 'informasi_publik_detail.id_informasi_publik = informasi_publik.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('informasi_publik')
                    ->join('informasi_publik_detail', 'informasi_publik_detail.id_informasi_publik = informasi_publik.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'realisasi_anggaran') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('realisasi_anggaran')
                    ->join('realisasi_anggaran_detail', 'realisasi_anggaran_detail.id_realisasi_anggaran = realisasi_anggaran.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('realisasi_anggaran')
                    ->join('realisasi_anggaran_detail', 'realisasi_anggaran_detail.id_realisasi_anggaran = realisasi_anggaran.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'realisasi_pnbp') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('realisasi_pnbp')
                    ->join('realisasi_pnbp_detail', 'realisasi_pnbp_detail.id_realisasi_pnbp = realisasi_pnbp.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('realisasi_pnbp')
                    ->join('realisasi_pnbp_detail', 'realisasi_pnbp_detail.id_realisasi_pnbp = realisasi_pnbp.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'rkakl') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('rkakl')
                    ->join('rkakl_detail', 'rkakl_detail.id_rkakl = rkakl.id')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('rkakl')
                    ->join('rkakl_detail', 'rkakl_detail.id_rkakl = rkakl.id')
                    ->get()
                    ->getResult();
            }
        } else if ($kode == 'tahunan') {
            if ($tahun != null || $tahun != '') {
                return $this->db->table('tahunan')
                    ->where('tahun', $tahun)
                    ->get()
                    ->getResult();
            } else {
                return $this->db->table('tahunan')
                    ->get()
                    ->getResult();
            }
        } else {
            return [
                'pesan' => 'Kode Not Found 404',
                'status' => '404'
            ];
        }
    }
}
