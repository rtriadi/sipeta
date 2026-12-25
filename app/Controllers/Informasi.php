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

class Informasi extends BaseController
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

	public function index($kode)
	{
		$data = [
			'parent' => 'Informasi',
			'child' => 'Informasi',
			'kode' => $kode,
			'validation' => \Config\Services::validation(),
			'js' => base_url('/assets/mycustomjs/informasi.js')
		];
		return view('guest/v_informasi', $data);
	}

	public function getRating()
	{
		$data = [
			$this->modelHome->get1(),
			$this->modelHome->get2(),
			$this->modelHome->get3(),
			$this->modelHome->get4(),
			$this->modelHome->get5()
		];
		echo json_encode($data);
	}
	public function cariData()
	{
		$laporan = $this->request->getGet('laporan');
		$semester = $this->request->getGet('semester');
		$bulan = $this->request->getGet('bulan');
		$tahun = $this->request->getGet('tahun');

		switch ($laporan) {
			case 'lhkpn':
				$data = [
					'tahun' => $tahun,
					'lhkpn' => $this->modelLhkpn->cariData($tahun)
				];
				echo view('guest/r_lhkpn', $data);
				break;
			case 'calk':
				$data = [
					'tahun' => $tahun,
					'calk' => $this->modelCalk->cariData($tahun)
				];
				echo view('guest/r_calk', $data);
				break;
			case 'dipa':
				$data = [
					'tahun' => $tahun,
					'dipa' => $this->modelDipa->cariData($tahun)
				];
				echo view('guest/r_dipa', $data);
				break;
			case 'neraca':
				$data = [
					'tahun' => $tahun,
					'neraca' => $this->modelNeraca->cariData($tahun)
				];
				echo view('guest/r_neraca', $data);
				break;
			case 'rkakl':
				$data = [
					'tahun' => $tahun,
					'rkakl' => $this->modelRkakl->cariData($tahun)
				];
				echo view('guest/r_rkakl', $data);
				break;
			case 'tahunan':
				$data = [
					'tahun' => $tahun,
					'tahunan' => $this->modelTahunan->cariData($tahun)
				];
				echo view('guest/r_tahunan', $data);
				break;
			case 'realisasi_anggaran':
				$data = [
					'bulan' => strtoupper($bulan),
					'tahun' => $tahun,
					'realisasi_anggaran' => $this->modelRealisasiAnggaran->cariData($bulan, $tahun)
				];
				echo view('guest/r_realisasi_anggaran', $data);
				break;
			case 'aset_inventaris':
				$data = [
					'tahun' => $tahun,
					'aset_inventaris' => $this->modelAsetInventaris->cariData($tahun)
				];
				echo view('guest/r_aset_inventaris', $data);
				break;
			case 'informasi_publik':
				$data = [
					'tahun' => $tahun,
					'informasi_publik' => $this->modelInformasiPublik->cariData($tahun)
				];
				echo view('guest/r_informasi_publik', $data);
				break;
			case 'lhkasn':
				$data = [
					'tahun' => $tahun,
					'lhkasn' => $this->modelLhkasn->cariData($tahun)
				];
				echo view('guest/r_lhkasn', $data);
				break;
			case 'realisasi_pnbp':
				$data = [
					'semester' => 'SEMESTER ' . $semester,
					'tahun' => $tahun,
					'realisasi_pnbp' => $this->modelRealisasiPnbp->cariData('Semester ' . $semester, $tahun)
				];
				echo view('guest/r_realisasi_pnbp', $data);
				break;
			case 'biaya_perkara':
				$data = [
					'tahun' => $tahun,
					'biaya_perkara' => $this->modelBiayaPerkara->cariData($tahun)
				];
				echo view('guest/r_biaya_perkara', $data);
				break;
			case 'keuangan':
				$data = [
					'tahun' => $tahun,
					'keuangan' => $this->modelKeuangan->cariData($tahun)
				];
				echo view('guest/r_keuangan', $data);
				break;
			case 'lkjip':
				$data = [
					'tahun' => $tahun,
					'lkjip' => $this->modelLkjip->cariData($tahun)
				];
				echo view('guest/r_lkjip', $data);
				break;
		}
	}

	public function submit_rating()
	{
		if (!$this->validate([
			'ip' => [
				'rules' => 'required|is_unique[rating.ip]',
				'errors' => [
					'required' => '{field} harus diisi',
					'is_unique' => 'Rating hanya bisa diberikan 1x. Anda sudah pernah memberikan rating'
				]
			],
			'nama' => [
				'rules' => 'required',
				'errors' => [
					'required' => '{field} harus diisi',
				]
			],
			'rating' => [
				'rules' => 'required',
				'errors' => [
					'required' => '{field} harus diisi',
				]
			]
		])) {
			return redirect()->to(site_url('home'))->withInput();
		}
		$data = [
			'ip' => $this->request->getPost('ip'),
			'nama' => $this->request->getPost('nama'),
			'rating' => $this->request->getPost('rating'),
			'keterangan' => $this->request->getPost('keterangan')
		];
		$this->modelHome->save($data);
		session()->setFlashdata('pesan', 'Terima kasih atas masukan yang diberikan.');
		return redirect()->to(site_url('home'));
	}
}
