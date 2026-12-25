<?= $this->extend('layout/v_template_pencarian') ?>

<?= $this->section('content') ?>
<?php
$selectedSlug = (string) ($selectedReport['slug'] ?? 'dipa');
$defaultYear  = (int) ($availableYears[0] ?? date('Y'));
?>
<div id="sipeta-portal" data-base-url="<?= esc(rtrim(base_url('/'), '/'), 'attr') ?>" data-preserve-year="1">
    <?php if ($msg = session()->getFlashdata('success')) : ?>
        <div class="alert alert-sipeta-success" role="status"><?= esc((string) $msg) ?></div>
    <?php endif; ?>
    <?php if ($err = session()->getFlashdata('error')) : ?>
        <div class="alert alert-sipeta-danger" role="alert"><?= esc((string) $err) ?></div>
    <?php endif; ?>

    <div class="sipeta-card p-3 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h5 fw-bold mb-0"><?= esc((string) ($selectedReport['full_title'] ?? 'Informasi Transparansi SIPETA')) ?></h1>
            <a href="<?= esc(base_url('/'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                Buka Portal Lengkap
            </a>
        </div>

        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label for="filter-laporan" class="form-label">Jenis Laporan</label>
                <select id="filter-laporan" name="laporan" class="form-select">
                    <?php foreach ($reports as $slug => $rep) : ?>
                        <option value="<?= esc($slug, 'attr') ?>" data-period="<?= esc($rep['period_type'], 'attr') ?>" <?= $slug === $selectedSlug ? 'selected' : '' ?>>
                            <?= esc($rep['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="filter-tahun" class="form-label">Tahun</label>
                <input type="number" id="filter-tahun" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $defaultYear, 'attr') ?>">
            </div>
            <div class="col-6 col-md-3 d-none" id="wrap-bulan">
                <label for="filter-bulan" class="form-label">Bulan</label>
                <select id="filter-bulan" name="bulan" class="form-select">
                    <option value="">Semua Bulan</option>
                    <?php foreach ($months as $mName) : ?>
                        <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 d-none" id="wrap-semester">
                <label for="filter-semester" class="form-label">Semester</label>
                <select id="filter-semester" name="semester" class="form-select">
                    <option value="">Semua Semester</option>
                    <option value="Semester I">Semester I</option>
                    <option value="Semester II">Semester II</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <button type="button" id="btn-cari-laporan" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </div>

        <div class="mt-2 pt-2 border-top">
            <div id="year-pills" class="d-flex flex-wrap gap-2"></div>
        </div>
    </div>

    <div id="report-result-container" aria-live="polite">
        <div class="sipeta-card p-4 text-center text-secondary-readable">Memuat dokumen...</div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= esc(base_url('assets/js/sipeta-portal.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
