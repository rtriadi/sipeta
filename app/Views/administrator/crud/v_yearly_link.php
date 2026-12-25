<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-1"><?= esc($child) ?></h1>
        <p class="small text-secondary-readable mb-0"><?= esc($description) ?></p>
    </div>
    <button type="button" id="crud-add-btn" class="btn btn-primary">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Data
    </button>
</div>

<div class="alert <?= $statusTahun ? 'alert-sipeta-success' : 'alert-sipeta-warning' ?> mb-3" role="status">
    <i class="bi <?= $statusTahun ? 'bi-check-circle-fill' : 'bi-info-circle-fill' ?> me-2" aria-hidden="true"></i>
    <?= $statusTahun
        ? 'Dokumen ' . esc($child) . ' untuk tahun ' . esc((string) $tahunNow) . ' sudah terunggah.'
        : 'Dokumen ' . esc($child) . ' untuk tahun ' . esc((string) $tahunNow) . ' belum diunggah.' ?>
</div>

<div id="sipeta-crud-app" class="sipeta-card overflow-hidden" data-endpoint="<?= esc(base_url($route), 'attr') ?>" data-mode="yearly_link">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="crud-search" class="visually-hidden">Cari data</label>
            <input type="search" id="crud-search" class="form-control" placeholder="Cari tahun atau nama dokumen...">
        </div>
        <span id="crud-page-info" class="small text-secondary-readable">Memuat...</span>
    </div>

    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col" style="width: 110px;">Tahun</th>
                    <th scope="col">Nama Dokumen</th>
                    <th scope="col">Tautan</th>
                    <th scope="col" class="text-end" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="crud-tbody"></tbody>
        </table>
    </div>

    <div class="p-3 border-top d-flex justify-content-end gap-2">
        <button type="button" id="crud-prev" class="btn btn-sm btn-outline-secondary" disabled>Sebelumnya</button>
        <button type="button" id="crud-next" class="btn btn-sm btn-outline-secondary" disabled>Berikutnya</button>
    </div>
</div>

<!-- Single Reusable Modal -->
<div class="modal fade" id="crud-modal" tabindex="-1" aria-labelledby="crud-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="crud-form" novalidate>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="crud-modal-title">Tambah Data</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div id="crud-form-errors" class="alert alert-sipeta-danger d-none" role="alert"></div>

                    <div class="mb-3">
                        <label for="field-tahun" class="form-label">Tahun</label>
                        <input type="number" id="field-tahun" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $tahunNow, 'attr') ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="field-nama" class="form-label">Nama Laporan</label>
                        <input type="text" id="field-nama" name="nama" class="form-control" maxlength="255" placeholder="Contoh: <?= esc($child . ' Tahun ' . $tahunNow, 'attr') ?>" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-0">
                        <label for="field-laporan" class="form-label">Tautan Dokumen (Google Drive / URL HTTPS)</label>
                        <input type="url" id="field-laporan" name="laporan" class="form-control" maxlength="255" placeholder="https://drive.google.com/file/d/..." required>
                        <div class="form-text">Harus diawali dengan https:// atau http://.</div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="crud-submit-btn" class="btn btn-primary">
                        <i class="bi bi-check-lg" aria-hidden="true"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
