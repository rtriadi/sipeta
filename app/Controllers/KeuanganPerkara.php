<?php

namespace App\Controllers;

use App\Models\KeuanganPerkaraModel;

class KeuanganPerkara extends BaseController
{
    public function __construct()
    {
        $this->modelKeuanganPerkara = new KeuanganPerkaraModel();
    }
    public function index()
    {
        $data = [
            'parent' => 'Laporan Keuangan Perkara',
            'child' => 'Laporan Biaya Perkara',
            'keuangan_perkara' => $this->modelKeuanganPerkara->findAll(),
            'js' => ''
        ];
        return view('administrator/laporan_keuangan_perkara/laporan_biaya_perkara/v_keuangan_perkara', $data);
    }

    public function importExcel()
    {
        $insert = 0;
        $update = 0;

        $validation =  \Config\Services::validation();
        $file = $this->request->getFile('fileexcel');

        $data = array(
            'fileexcel' => $file,
        );

        if ($validation->run($data, 'import') == FALSE) {

            session()->setFlashdata('errors', $validation->getErrors());
            return redirect()->to(base_url('keuanganperkara'));
        } else {

            // ambil extension dari file excel
            $extension = $file->getClientExtension();

            // format excel 2007 ke bawah
            if ('xls' == $extension) {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
                // format excel 2010 ke atas
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }
            $spreadsheet = $reader->load($file);
            $allDataInSheet = $spreadsheet->getActiveSheet()->toArray();
            $flag = true;
            $i = 0;
            foreach ($allDataInSheet as $value) {
                // lewati baris ke 0 pada file excel
                // dalam kasus ini, array ke 0 adalah para title
                if ($flag) {
                    $flag = false;
                    continue;
                }

                $inserdata[$i]['bulan'] = $value[0];
                $inserdata[$i]['tahun'] = $value[1];
                $inserdata[$i]['saldo_awal'] = $value[2];
                $inserdata[$i]['penerimaan'] = $value[3];
                $inserdata[$i]['biaya_proses_atk_pemberkasan'] = $value[4];
                $inserdata[$i]['biaya_panggilan'] = $value[5];
                $inserdata[$i]['biaya_penerjemah'] = $value[6];
                $inserdata[$i]['biaya_pemberitahuan'] = $value[7];
                $inserdata[$i]['biaya_sita'] = $value[8];
                $inserdata[$i]['biaya_pemeriksaan_setempat'] = $value[9];
                $inserdata[$i]['biaya_sumpah'] = $value[10];
                $inserdata[$i]['biaya_saksi_ahli'] = $value[11];
                $inserdata[$i]['biaya_pengiriman'] = $value[12];
                $inserdata[$i]['materai'] = $value[13];
                $inserdata[$i]['pnbp_biaya_pendaftaran'] = $value[14];
                $inserdata[$i]['redaksi'] = $value[15];
                $inserdata[$i]['pnbp_lain_lain'] = $value[16];
                $inserdata[$i]['pengembalian_sisa_panjar'] = $value[17];
                $inserdata[$i]['biaya_lain_lain'] = $value[18];
                $inserdata[$i]['saldo_akhir'] = $value[19];
                $inserdata[$i]['jumlah'] = $value[20];
                $i++;
            }

            foreach ($inserdata as $dt) {
                $counter = 0;
                $check = $this->modelKeuanganPerkara->checkAlreadyExist($dt['bulan'], $dt['tahun']);
                foreach ($check as $key => $value) {
                    $counter++;
                }
                $data = [
                    'bulan' => $dt['bulan'],
                    'tahun' => $dt['tahun'],
                    'saldo_awal' => $dt['saldo_awal'],
                    'penerimaan' => $dt['penerimaan'],
                    'biaya_proses_atk_pemberkasan' => $dt['biaya_proses_atk_pemberkasan'],
                    'biaya_panggilan' => $dt['biaya_panggilan'],
                    'biaya_penerjemah' => $dt['biaya_penerjemah'],
                    'biaya_pemberitahuan' => $dt['biaya_pemberitahuan'],
                    'biaya_sita' => $dt['biaya_sita'],
                    'biaya_pemeriksaan_setempat' => $dt['biaya_pemeriksaan_setempat'],
                    'biaya_sumpah' => $dt['biaya_sumpah'],
                    'biaya_saksi_ahli' => $dt['biaya_saksi_ahli'],
                    'biaya_pengiriman' => $dt['biaya_pengiriman'],
                    'materai' => $dt['materai'],
                    'pnbp_biaya_pendaftaran' => $dt['pnbp_biaya_pendaftaran'],
                    'redaksi' => $dt['redaksi'],
                    'pnbp_lain_lain' => $dt['pnbp_lain_lain'],
                    'pengembalian_sisa_panjar' => $dt['pengembalian_sisa_panjar'],
                    'biaya_lain_lain' => $dt['biaya_lain_lain'],
                    'saldo_akhir' => $dt['saldo_akhir'],
                    'jumlah' => $dt['jumlah']
                ];
                if ($counter > 0) {
                    $updates = $this->modelKeuanganPerkara->edit($data);
                    if ($updates) {
                        $update++;
                    }
                } else {
                    $inserts = $this->modelKeuanganPerkara->insert($data);
                    if ($inserts) {
                        $insert++;
                    }
                }
            }
            session()->setFlashdata('pesan', 'Insert = ' . $insert . ' Update = ' . $update);
            return redirect()->to(base_url('/keuanganperkara'));
        }
    }
}
