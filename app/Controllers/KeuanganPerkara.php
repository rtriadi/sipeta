<?php

namespace App\Controllers;

class KeuanganPerkara extends BaseUnifiedReportController
{
    protected function reportSlug(): string
    {
        return 'keuangan-perkara';
    }
}
