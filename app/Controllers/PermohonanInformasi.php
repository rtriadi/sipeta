<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Legacy PermohonanInformasi route cleanly redirected to InformasiPublik
 * (production database replaced permohonan_informasi with informasi_publik).
 */
class PermohonanInformasi extends BaseController
{
    public function index(): RedirectResponse
    {
        return redirect()->to(base_url('informasipublik'));
    }
}
