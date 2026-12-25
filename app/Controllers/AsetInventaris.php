<?php

namespace App\Controllers;

use App\Models\AsetInventarisModel;
use App\Models\BaseDataTableModel;

class AsetInventaris extends BaseYearlyLinkController
{
    private AsetInventarisModel $model;

    public function __construct()
    {
        $this->model = new AsetInventarisModel();
    }

    protected function reportModel(): BaseDataTableModel { return $this->model; }
    protected function reportTable(): string { return 'aset_inventaris'; }
    protected function reportTitle(): string { return 'Daftar Aset & Inventaris'; }
    protected function reportParent(): string { return 'Kinerja & Kepatuhan'; }
    protected function reportRoute(): string { return 'asetinventaris'; }
    protected function reportDescription(): string { return 'Kelola tautan dokumen daftar aset dan inventaris BMN per tahun.'; }
}
