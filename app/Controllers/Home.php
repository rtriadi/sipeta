<?php

namespace App\Controllers;

use App\Models\RatingModel;
use App\Services\TransparencyService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ReportCatalog;

class Home extends BaseController
{
    public function index(): string
    {
        $catalog = config(ReportCatalog::class);
        $service = new TransparencyService();
        $ratings = (new RatingModel())->getSummary();

        return view('guest/v_home', [
            'title'         => 'Portal Transparansi - SIPETA PA Gorontalo',
            'grouped'       => $catalog->grouped(),
            'reports'       => $catalog->reports,
            'catalogStats'  => $service->getCatalogStats(),
            'ratingSummary' => $ratings,
            'activeTab'     => session()->getFlashdata('active_tab') ?? 'laporan',
            'months'        => sipeta_months(),
        ]);
    }

    /**
     * Return rating distribution as proper application/json via single GROUP BY query.
     */
    public function getRating(): ResponseInterface
    {
        $summary = (new RatingModel())->getSummary();

        return $this->response->setJSON([
            'counts'  => $summary['counts'],
            'total'   => $summary['total'],
            'average' => $summary['average'],
            // Backward-compatible legacy shape for any existing consumer script
            'legacy'  => [
                ['r1' => (string) $summary['counts'][1]],
                ['r2' => (string) $summary['counts'][2]],
                ['r3' => (string) $summary['counts'][3]],
                ['r4' => (string) $summary['counts'][4]],
                ['r5' => (string) $summary['counts'][5]],
            ],
        ]);
    }

    /**
     * Return available years for a selected report slug.
     */
    public function availableYears(string $slug): ResponseInterface
    {
        $service = new TransparencyService();
        $catalog = config(ReportCatalog::class);
        $def     = $catalog->findBySlug($slug) ?? $catalog->findByLegacyKode($slug);

        if ($def === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'sukses' => false,
                'pesan'  => 'Jenis laporan tidak ditemukan.',
                'years'  => [],
            ]);
        }

        return $this->response->setJSON([
            'sukses'      => true,
            'slug'        => $def['slug'],
            'period_type' => $def['period_type'],
            'years'       => $service->getAvailableYears($def['slug']),
        ]);
    }

    /**
     * Render sanitized HTML partial for a guest report search.
     */
    public function cariData(): ResponseInterface
    {
        $rawLaporan = trim((string) ($this->request->getGet('laporan') ?? ''));
        $rawTahun   = trim((string) ($this->request->getGet('tahun') ?? ''));
        $rawBulan   = trim((string) ($this->request->getGet('bulan') ?? ''));
        $rawSem     = trim((string) ($this->request->getGet('semester') ?? ''));

        $catalog = config(ReportCatalog::class);
        $def     = $catalog->findBySlug($rawLaporan) ?? $catalog->findByLegacyKode($rawLaporan);

        if ($def === null) {
            return $this->response->setStatusCode(400)->setBody(
                view('guest/partials/report_empty', [
                    'title'          => 'Jenis Laporan Tidak Valid',
                    'message'        => 'Silakan pilih jenis laporan yang tersedia pada daftar.',
                    'availableYears' => [],
                    'slug'           => '',
                ])
            );
        }

        $tahun = ($rawTahun !== '' && ctype_digit($rawTahun)) ? (int) $rawTahun : null;
        if ($tahun !== null && ($tahun < 2000 || $tahun > 2100)) {
            $tahun = null;
        }

        $service = new TransparencyService();
        $result  = $service->searchReport($def['slug'], $tahun, $rawBulan !== '' ? $rawBulan : null, $rawSem !== '' ? $rawSem : null);

        return $this->response->setBody(
            view('guest/partials/report_result', [
                'result' => $result,
            ])
        );
    }

    /**
     * Submit public satisfaction rating with server-derived IP, strict validation, and rate limiting.
     */
    public function submit_rating(): RedirectResponse
    {
        return $this->handleRatingSubmission(base_url('/'));
    }

    protected function handleRatingSubmission(string $redirectUrl): RedirectResponse
    {
        if (ENVIRONMENT !== 'testing') {
            $throttler = service('throttler');
            $key       = 'rating_submit_' . md5($this->request->getIPAddress());
            if ($throttler->check($key, 5, 300) === false) {
                return redirect()->to($redirectUrl)
                    ->with('active_tab', 'rating')
                    ->with('error', 'Terlalu banyak pengiriman penilaian. Silakan coba kembali beberapa menit lagi.');
            }
        }

        $rules = [
            'nama' => [
                'label'  => 'Nama Lengkap',
                'rules'  => ['required', 'string', 'min_length[2]', 'max_length[120]'],
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama lengkap minimal 2 karakter.',
                ],
            ],
            'rating' => [
                'label'  => 'Penilaian',
                'rules'  => ['required', 'in_list[1,2,3,4,5]'],
                'errors' => [
                    'required' => 'Silakan pilih nilai kepuasan (1 sampai 5).',
                    'in_list'  => 'Nilai kepuasan harus di antara 1 sampai 5.',
                ],
            ],
            'keterangan' => [
                'label'  => 'Saran dan Masukan',
                'rules'  => ['permit_empty', 'string', 'max_length[1000]'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($redirectUrl)
                ->withInput()
                ->with('active_tab', 'rating')
                ->with('errors', $this->validator->getErrors());
        }

        // Always derive client IP server-side (never trust client-submitted hidden input!)
        $clientIp    = $this->request->getIPAddress();
        $ratingModel = new RatingModel();

        $alreadyRated = $ratingModel->where('ip', $clientIp)->countAllResults() > 0;
        if ($alreadyRated) {
            return redirect()->to($redirectUrl)
                ->withInput()
                ->with('active_tab', 'rating')
                ->with('error', 'Alamat IP Anda sudah pernah mengirimkan penilaian. Terima kasih atas partisipasi Anda.');
        }

        $ratingModel->insert([
            'ip'         => $clientIp,
            'nama'       => trim((string) $this->request->getPost('nama')),
            'rating'     => (string) $this->request->getPost('rating'),
            'keterangan' => trim((string) ($this->request->getPost('keterangan') ?? '')),
        ]);
        $ratingModel->invalidateCache();

        return redirect()->to($redirectUrl)
            ->with('active_tab', 'rating')
            ->with('success', 'Terima kasih. Penilaian dan masukan Anda telah berhasil disimpan.');
    }
}
