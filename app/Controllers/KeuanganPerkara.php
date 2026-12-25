<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Legacy KeuanganPerkara route cleanly redirected to BiayaPerkara
 * (both refer to Laporan Keuangan Biaya Perkara in the unified yearly document model).
 */
class KeuanganPerkara extends BaseController
{
    public function index(): RedirectResponse
    {
        return redirect()->to(base_url('biayaperkara'));
    }
}
