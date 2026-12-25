<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\LkjipModel;

class Lkjip extends BaseYearlyLinkController
{
    private LkjipModel $model;

    public function __construct()
    {
        $this->model = new LkjipModel();
    }

    protected function reportModel(): BaseDataTableModel { return $this->model; }
    protected function reportTable(): string { return 'lkjip'; }
    protected function reportTitle(): string { return 'LKjIP (SAKIP)'; }
    protected function reportParent(): string { return 'Kinerja & Kepatuhan'; }
    protected function reportRoute(): string { return 'lkjip'; }
    protected function reportDescription(): string { return 'Kelola tautan dokumen Laporan Kinerja Instansi Pemerintah (LKjIP).'; }
}
