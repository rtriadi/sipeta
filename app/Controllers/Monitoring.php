<?php

namespace App\Controllers;

use App\Models\HomeModel;
use App\Models\LhkpnModel;
use App\Models\CalkModel;
use App\Models\DipaModel;
use App\Models\NeracaModel;
use App\Models\RkaklModel;
use App\Models\TahunanModel;
use App\Models\RealisasiAnggaranModel;
use App\Models\AsetInventarisModel;
use App\Models\InformasiPublikModel;
use App\Models\PengaduanModel;
use App\Models\LhkasnModel;
use App\Models\RealisasiPnbpModel;
use App\Models\BiayaPerkaraModel;
use App\Models\KeuanganModel;
use App\Models\LkjipModel;

class Monitoring extends BaseController
{

    function __construct()
    {
        $this->modelHome = new HomeModel();
        $this->modelLhkpn = new LhkpnModel();
        $this->modelCalk = new CalkModel();
        $this->modelDipa = new DipaModel();
        $this->modelNeraca = new NeracaModel();
        $this->modelRkakl = new RkaklModel();
        $this->modelTahunan = new TahunanModel();
        $this->modelRealisasiAnggaran = new RealisasiAnggaranModel();
        $this->modelAsetInventaris = new AsetInventarisModel();
        $this->modelInformasiPublik = new InformasiPublikModel();
        $this->modelPengaduan = new PengaduanModel();
        $this->modelLhkasn = new LhkasnModel();
        $this->modelBiayaPerkara = new BiayaPerkaraModel();
        $this->modelRealisasiPnbp = new RealisasiPnbpModel();
        $this->modelKeuangan = new KeuanganModel();
        $this->modelLkjip = new LkjipModel();
    }

    public function index()
    {
        $data = [
            'parent' => 'Monitoring',
            'child' => 'Monitoring',
            'validation' => \Config\Services::validation(),
            'js' => base_url('/assets/mycustomjs/monitoring.js')
        ];
        return view('administrator/v_monitoring', $data);
    }

    public function cariData($tahun)
    {
        /*  $tahun = $this->request->getPost('tahun'); */
        $data = [
            'lhkpn' => $this->modelLhkpn->cariData($tahun),
            'calk' => $this->modelCalk->cariData($tahun),
            'dipa' => $this->modelDipa->cariData($tahun),
            'neraca' => $this->modelNeraca->cariData($tahun),
            'rkakl' => $this->modelRkakl->cariData($tahun),
            'tahunan' => $this->modelTahunan->cariData($tahun),
            'realisasi_anggaran' => $this->modelRealisasiAnggaran->cariData(null, $tahun),
            'aset_inventaris' => $this->modelAsetInventaris->cariData($tahun),
            'informasi_publik' => $this->modelInformasiPublik->cariData($tahun),
            'lhkasn' => $this->modelLhkasn->cariData($tahun),
            'realisasi_pnbp' => $this->modelRealisasiPnbp->cariData(null, $tahun),
            'biaya_perkara' => $this->modelBiayaPerkara->cariData($tahun),
            'keuangan' => $this->modelKeuangan->cariData($tahun),
            'lkjip' => $this->modelLkjip->cariData($tahun)
        ];
        return json_encode($data);
    }
}
