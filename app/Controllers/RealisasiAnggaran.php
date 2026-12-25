<?php

namespace App\Controllers;

class RealisasiAnggaran extends BaseUnifiedReportController
{
    protected function reportSlug(): string
    {
        return 'realisasi-anggaran';
    }
}
