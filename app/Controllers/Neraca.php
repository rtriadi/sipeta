<?php

namespace App\Controllers;

class Neraca extends BaseUnifiedReportController
{
    protected function reportSlug(): string
    {
        return 'neraca';
    }
}
