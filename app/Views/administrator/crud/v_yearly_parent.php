<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
    <div class="flex-grow-1" style="min-width: 260px; max-width: 720px;">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 font-display fw-bold mb-1"><?= esc($child) ?></h1>
        <p class="small text-secondary-readable mb-0">
            <?= esc($description) ?> Buat periode tahun terlebih dahulu, lalu klik <strong>Kelola Dokumen</strong> untuk menambahkan nama dan tautan Google Drive.
        </p>
    </div>
    <button type="button" id="crud-add-btn" class="btn btn-primary flex-shrink-0">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Tahun
    </button>
</div>

<?php if (! empty($statusAlert)) : ?>
    <div class="alert <?= $statusAlert['ok'] ? 'alert-sipeta-success' : 'alert-sipeta-warning' ?> mb-4" role="status" data-reveal>
        <i class="bi <?= $statusAlert['ok'] ? 'bi-check-circle-fill' : 'bi-info-circle-fill' ?> me-2" aria-hidden="true"></i>
        <?= esc((string) $statusAlert['message']) ?>
    </div>
<?php endif; ?>

<div
    id="sipeta-crud-app"
    class="sipeta-card overflow-hidden"
    data-endpoint="<?= esc(base_url($route), 'attr') ?>"
    data-detail-url="<?= esc(base_url($route . '/detail'), 'attr') ?>"
    data-mode="yearly_parent"
    data-reveal
>
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="crud-search" class="visually-hidden">Cari tahun</label>
            <input type="search" id="crud-search" class="form-control" placeholder="Cari tahun anggaran...">
        </div>
        <span id="crud-page-info" class="small text-secondary-readable tabular-nums">Memuat...</span>
    </div>

    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 56px;">No</th>
                    <th scope="col">Tahun</th>
                    <th scope="col">Dokumen Terunggah</th>
                    <th scope="col">Diperbarui</th>
                    <th scope="col" class="text-end" style="width: 310px;">Aksi</th>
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

<div class="modal fade" id="crud-modal" tabindex="-1" aria-labelledby="crud-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="crud-form" novalidate>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5 fw-bold" id="crud-modal-title">Tambah Periode Tahun</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div id="crud-form-errors" class="alert alert-sipeta-danger d-none" role="alert"></div>
                    <div class="mb-0">
                        <label for="field-tahun" class="form-label">Tahun</label>
                        <input type="number" id="field-tahun" name="tahun" class="form-control tabular-nums" min="2000" max="2100" value="<?= esc((string) $tahunNow, 'attr') ?>" required>
                        <div class="form-text">Setelah periode tahun disimpan, klik tombol <strong>Kelola Dokumen</strong> untuk mengisi nama dan tautan Google Drive.</div>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="crud-submit-btn" class="btn btn-primary">
                        <i class="bi bi-check-lg" aria-hidden="true"></i> Simpan Tahun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
