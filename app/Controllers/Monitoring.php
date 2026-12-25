<?php

namespace App\Controllers;

use App\Services\MonitoringService;
use CodeIgniter\HTTP\ResponseInterface;

class Monitoring extends BaseController
{
    public function index(): string
    {
        $yearParam = trim((string) ($this->request->getGet('tahun') ?? ''));
        $tahun     = ($yearParam !== '' && ctype_digit($yearParam)) ? (int) $yearParam : (int) date('Y');
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $summary = (new MonitoringService())->getCompleteness($tahun);

        return view('administrator/v_monitoring', [
            'title'   => 'Monitoring Kelengkapan Laporan - SIPETA',
            'parent'  => 'Monitoring',
            'child'   => 'Kelengkapan Laporan',
            'tahun'   => $tahun,
            'summary' => $summary,
        ]);
    }

    public function cariData(?string $tahun = null): ResponseInterface
    {
        $raw = $tahun ?? (string) ($this->request->getGet('tahun') ?? date('Y'));
        $yr  = ctype_digit(trim($raw)) ? (int) trim($raw) : (int) date('Y');
        if ($yr < 2000 || $yr > 2100) {
            return $this->response->setStatusCode(422)->setJSON([
                'sukses' => false,
                'pesan'  => 'Parameter tahun harus berupa 4 digit angka antara 2000 dan 2100.',
            ]);
        }

        $summary = (new MonitoringService())->getCompleteness($yr);

        return $this->response->setJSON([
            'sukses' => true,
            'data'   => $summary,
        ]);
    }
}
