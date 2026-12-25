<?php

namespace App\Controllers;

use App\Services\ReportApiService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\ReportCatalog;

/**
 * Backward-compatible Legacy Adapter for GET /api?kode=...&tahun=...
 * Replaces the insecure $routes->resource('api') RPC multiplexer while preventing
 * sudden breakage for external consumers (Aplikasi IS / pa-gorontalo.go.id).
 * Emits standard RFC Deprecation, Sunset, and Link successor-version headers.
 */
class Api extends BaseController
{
    public function index(): ResponseInterface
    {
        $kode  = trim((string) ($this->request->getGet('kode') ?? ''));
        $tahun = $this->request->getGet('tahun');
        $tahunStr = $tahun !== null ? trim((string) $tahun) : null;

        if ($tahunStr !== null && $tahunStr !== '' && ! ctype_digit($tahunStr)) {
            return sipeta_problem_response(
                $this->response,
                422,
                'Validation Failed',
                'Parameter tahun harus berupa angka 4 digit.',
                'validation-failed',
                '/api',
                ['tahun' => 'Tahun harus berupa angka.']
            );
        }

        $catalog = config(ReportCatalog::class);
        $def     = $kode !== '' ? $catalog->findByLegacyKode($kode) : null;

        if ($def === null) {
            return sipeta_problem_response(
                $this->response,
                404,
                'Not Found',
                'Parameter kode tidak ditemukan. Gunakan REST API v1 di /api/v1/reports.',
                'not-found',
                '/api'
            )
                ->setHeader('Deprecation', 'true')
                ->setHeader('Sunset', 'Thu, 31 Dec 2026 23:59:59 GMT')
                ->setHeader('Link', '<' . base_url('api/v1/reports') . '>; rel="successor-version"');
        }

        // Log legacy usage so operators can identify remaining external consumers before sunset
        log_message('info', '[Legacy API] kode={kode} tahun={tahun} ip={ip} ua={ua}', [
            'kode'  => $kode,
            'tahun' => $tahunStr ?? 'all',
            'ip'    => $this->request->getIPAddress(),
            'ua'    => mb_substr($this->request->getHeaderLine('User-Agent'), 0, 120),
        ]);

        $rows = (new ReportApiService())->legacyFlatExport($kode, $tahunStr, 500) ?? [];

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/json; charset=UTF-8')
            ->setHeader('Deprecation', 'true')
            ->setHeader('Sunset', 'Thu, 31 Dec 2026 23:59:59 GMT')
            ->setHeader('Link', '<' . base_url('api/v1/' . $def['slug']) . '>; rel="successor-version"')
            ->setHeader('Cache-Control', 'public, max-age=300')
            ->setBody((string) json_encode($rows, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}
