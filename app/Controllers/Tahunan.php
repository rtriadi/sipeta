<?php

namespace App\Controllers;

use App\Models\BaseDataTableModel;
use App\Models\TahunanModel;

class Tahunan extends BaseYearlyLinkController
{
    private TahunanModel $model;

    public function __construct()
    {
        $this->model = new TahunanModel();
    }

    protected function reportModel(): BaseDataTableModel { return $this->model; }
    protected function reportTable(): string { return 'tahunan'; }
    protected function reportTitle(): string { return 'Laporan Tahunan'; }
    protected function reportParent(): string { return 'Kinerja & Kepatuhan'; }
    protected function reportRoute(): string { return 'tahunan'; }
    protected function reportDescription(): string { return 'Kelola tautan dokumen Laporan Tahunan Pengadilan Agama Gorontalo.'; }
}
