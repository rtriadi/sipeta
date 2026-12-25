<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php
$tables     = $summary['tables'] ?? [];
$tableCount = (int) ($summary['table_count'] ?? 0);
$totalRows  = (int) ($summary['total_rows'] ?? 0);
$driver     = (string) ($summary['driver'] ?? 'MySQLi');
$dbName     = (string) ($summary['database'] ?? 'sipeta');
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
    <div class="flex-grow-1" style="min-width: 260px; max-width: 720px;">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 font-display fw-bold mb-1">Backup Database MySQL</h1>
        <p class="small text-secondary-readable mb-0">
            Unduh salinan lengkap struktur tabel dan seluruh isi data database dalam format dump <code>.sql</code> yang siap diimpor langsung ke phpMyAdmin atau MySQL/MariaDB.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
        <form method="post" action="<?= esc(base_url('backup/download'), 'attr') ?>" class="d-inline">
            <?= csrf_field() ?>
            <input type="hidden" name="format" value="sql">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-cloud-arrow-down" aria-hidden="true"></i> Unduh Backup SQL (.sql)
            </button>
        </form>

        <?php if (! empty($gzipEnabled)) : ?>
            <form method="post" action="<?= esc(base_url('backup/download'), 'attr') ?>" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="format" value="gz">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-zip" aria-hidden="true"></i> Unduh Terkompresi (.sql.gz)
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="alert alert-sipeta-warning mb-4" role="note" data-reveal>
    <i class="bi bi-shield-lock-fill me-2" aria-hidden="true"></i>
    <strong>Keamanan File Backup:</strong> File dump berisi seluruh data arsip dan akun pengguna. Simpan di penyimpanan aman (bukan di folder publik website) dan hindari membagikannya ke pihak yang tidak berwenang.
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold text-secondary-readable d-block mb-1">Database Aktif</span>
            <span class="h4 font-display fw-bold mb-0 d-block text-truncate"><?= esc($dbName) ?></span>
            <span class="small text-secondary-readable">Driver: <?= esc($driver) ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold text-secondary-readable d-block mb-1">Jumlah Tabel</span>
            <span class="h2 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-primary);"><?= esc((string) $tableCount) ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold text-secondary-readable d-block mb-1">Total Baris Data</span>
            <span class="h2 font-display fw-bold mb-0 tabular-nums"><?= esc(number_format($totalRows, 0, ',', '.')) ?></span>
        </div>
    </div>
</div>

<div class="sipeta-card overflow-hidden" data-reveal>
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h5 font-display fw-bold mb-0">Daftar Tabel yang Akan Disertakan</h2>
            <p class="small text-secondary-readable mb-0">Seluruh struktur DDL dan isi baris di bawah ini dikemas secara otomatis tanpa perlu akses terminal.</p>
        </div>
        <span class="badge badge-sipeta-ok tabular-nums"><?= esc((string) $tableCount) ?> Tabel</span>
    </div>

    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 56px;">No</th>
                    <th scope="col">Nama Tabel</th>
                    <th scope="col" class="num-col" style="width: 180px;">Jumlah Baris</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tables as $idx => $tbl) : ?>
                    <tr>
                        <td class="tabular-nums text-secondary-readable"><?= $idx + 1 ?></td>
                        <td><code class="font-mono-code"><?= esc($tbl['name']) ?></code></td>
                        <td class="num-col fw-semibold"><?= esc(number_format((int) $tbl['rows'], 0, ',', '.')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

