<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\LhkasnModel;

class Lhkasn extends BaseYearlyLinkController
{
    private LhkasnModel $model;

    public function __construct()
    {
        $this->model = new LhkasnModel();
    }

    protected function reportModel(): BaseDataTableModel { return $this->model; }
    protected function reportTable(): string { return 'lhkasn'; }
    protected function reportTitle(): string { return 'LHKASN / LHK'; }
    protected function reportParent(): string { return 'Kinerja & Kepatuhan'; }
    protected function reportRoute(): string { return 'lhkasn'; }
    protected function reportDescription(): string { return 'Kelola tautan bukti pelaporan LHKASN tahunan aparatur.'; }
}
