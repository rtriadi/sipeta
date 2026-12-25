<?php

namespace App\Controllers;

use App\Models\RatingModel;
use App\Services\TransparencyService;
use CodeIgniter\HTTP\RedirectResponse;
use Config\ReportCatalog;

/**
 * Embeddable public transparency view for external portals (e.g., pa-gorontalo.go.id).
 * Fixes 46 production ArgumentCountError crashes by defaulting $kode = null.
 */
class Informasi extends Home
{
    public function index(?string $kode = null): string
    {
        $catalog = config(ReportCatalog::class);
        $service = new TransparencyService();

        $selectedReport = null;
        if ($kode !== null && $kode !== '') {
            if (ctype_digit($kode)) {
                $selectedReport = $catalog->findByEmbedCode((int) $kode);
            } else {
                $selectedReport = $catalog->findBySlug($kode) ?? $catalog->findByLegacyKode($kode);
            }
        }

        $selectedReport ??= $catalog->findBySlug('dipa');

        return view('guest/v_informasi', [
            'title'          => ($selectedReport['title'] ?? 'Informasi Publik') . ' - SIPETA',
            'kode'           => $kode ?? (string) ($selectedReport['embed_code'] ?? '1'),
            'selectedReport' => $selectedReport,
            'reports'        => $catalog->reports,
            'availableYears' => $selectedReport !== null ? $service->getAvailableYears($selectedReport['slug']) : [],
            'ratingSummary'  => (new RatingModel())->getSummary(),
            'activeTab'      => session()->getFlashdata('active_tab') ?? 'laporan',
            'months'         => sipeta_months(),
        ]);
    }

    public function submit_rating(): RedirectResponse
    {
        $rawKode = trim((string) ($this->request->getPost('kode') ?? ''));
        $target  = ($rawKode !== '' && preg_match('/^[a-zA-Z0-9\-_]+$/', $rawKode))
            ? base_url('informasi/' . $rawKode)
            : base_url('informasi');

        return $this->handleRatingSubmission($target);
    }
}
