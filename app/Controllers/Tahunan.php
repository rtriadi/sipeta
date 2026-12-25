<?php

namespace App\Controllers;

class Tahunan extends BaseUnifiedReportController
{
    protected function reportSlug(): string
    {
        return 'tahunan';
    }
}
