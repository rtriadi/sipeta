<?php

namespace App\Controllers;

class Keuangan extends BaseUnifiedReportController
{
    protected function reportSlug(): string
    {
        return 'keuangan';
    }
}
