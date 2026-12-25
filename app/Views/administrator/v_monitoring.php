<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php
$modules    = $summary['modules'] ?? [];
$uploaded   = (int) ($summary['uploaded_modules'] ?? 0);
$total      = (int) ($summary['total_modules'] ?? 0);
$percent    = (float) ($summary['completion_percent'] ?? 0.0);
$role       = (string) (session()->get('role') ?? '');
$incomplete = 0;
$missing    = 0;
foreach ($modules as $m) {
    if (($m['status'] ?? '') === 'incomplete') {
        $incomplete++;
    } elseif (($m['status'] ?? '') !== 'uploaded') {
        $missing++;
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
    <div>
        <span class="badge badge-sipeta-ok mb-2">Ikhtisar Publikasi</span>
        <h1 class="h3 font-display fw-bold mb-1">Monitoring Kelengkapan Laporan Tahun <?= esc((string) $tahun) ?></h1>
        <p class="text-secondary-readable mb-0">
            Pantau status unggahan seluruh <?= esc((string) $total) ?> kategori laporan transparansi beserta rincian dokumennya.
        </p>
    </div>

    <form method="get" action="<?= esc(base_url('monitoring'), 'attr') ?>" class="d-flex align-items-end gap-2">
        <div>
            <label for="monitoring-tahun" class="form-label small mb-1">Tahun Anggaran</label>
            <input type="number" id="monitoring-tahun" name="tahun" class="form-control tabular-nums" min="2000" max="2100" value="<?= esc((string) $tahun, 'attr') ?>" style="width: 124px;">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel" aria-hidden="true"></i> Tampilkan
        </button>
    </form>
</div>

<!-- Asymmetric Overview: Animated SVG Radial Ring + Interactive Status Filter Cards -->
<div class="row g-3 mb-4 align-items-stretch">
    <div class="col-12 col-xl-4" data-reveal>
        <div class="sipeta-card p-4 h-100 d-flex align-items-center gap-4">
            <div class="sipeta-radial-wrap">
                <svg class="sipeta-radial-svg" viewBox="0 0 112 112" role="img" aria-label="Ring kelengkapan <?= esc(number_format($percent, 1), 'attr') ?> persen">
                    <circle class="sipeta-radial-track" cx="56" cy="56" r="46"></circle>
                    <circle class="sipeta-radial-fill" cx="56" cy="56" r="46" data-radial-progress="<?= esc((string) $percent, 'attr') ?>"></circle>
                </svg>
                <div class="sipeta-radial-center">
                    <span class="h4 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-primary);"><?= esc(number_format($percent, 0)) ?>%</span>
                    <span class="small text-secondary-readable" style="font-size: 0.7rem;">Lengkap</span>
                </div>
            </div>
            <div>
                <div class="small fw-semibold text-secondary-readable mb-1">Capaian Tahun <?= esc((string) $tahun) ?></div>
                <div class="h4 font-display fw-bold mb-1 tabular-nums"><?= esc((string) $uploaded) ?> dari <?= esc((string) $total) ?> Modul</div>
                <p class="small text-secondary-readable mb-0">
                    Klik kartu status di samping untuk menyaring daftar modul secara langsung.
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="row g-3 h-100">
            <div class="col-6 col-md-3" data-reveal>
                <button type="button" class="sipeta-stat-filter h-100 is-active" data-status-filter="all" aria-pressed="true">
                    <span class="small fw-semibold text-secondary-readable">Semua Modul</span>
                    <span class="h3 font-display fw-bold mb-0 tabular-nums"><?= esc((string) $total) ?></span>
                    <span class="small text-secondary-readable">Tampilkan seluruhnya</span>
                </button>
            </div>
            <div class="col-6 col-md-3" data-reveal>
                <button type="button" class="sipeta-stat-filter h-100" data-status-filter="uploaded" aria-pressed="false">
                    <span class="small fw-semibold" style="color: var(--sipeta-primary);">Sudah Diunggah</span>
                    <span class="h3 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-primary);"><?= esc((string) $uploaded) ?></span>
                    <span class="small text-secondary-readable">Rincian lengkap</span>
                </button>
            </div>
            <div class="col-6 col-md-3" data-reveal>
                <button type="button" class="sipeta-stat-filter h-100" data-status-filter="incomplete" aria-pressed="false">
                    <span class="small fw-semibold" style="color: var(--sipeta-accent-text);">Belum Ada Detail</span>
                    <span class="h3 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-accent-text);"><?= esc((string) $incomplete) ?></span>
                    <span class="small text-secondary-readable">Perlu isi rincian</span>
                </button>
            </div>
            <div class="col-6 col-md-3" data-reveal>
                <button type="button" class="sipeta-stat-filter h-100" data-status-filter="missing" aria-pressed="false">
                    <span class="small fw-semibold" style="color: var(--sipeta-danger-text);">Belum Diunggah</span>
                    <span class="h3 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-danger-text);"><?= esc((string) $missing) ?></span>
                    <span class="small text-secondary-readable">Belum ada arsip</span>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="sipeta-card overflow-hidden" data-reveal>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 56px;">No</th>
                    <th scope="col">Jenis Laporan</th>
                    <th scope="col">Kelompok</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="num-col">Jumlah Arsip</th>
                    <th scope="col">Pembaruan Terakhir</th>
                    <?php if ($role === 'admin') : ?>
                        <th scope="col" class="text-end">Tindakan</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="monitoring-tbody">
                <?php foreach ($modules as $idx => $mod) :
                    $rowStatus = $mod['status'] === 'uploaded' ? 'uploaded' : ($mod['status'] === 'incomplete' ? 'incomplete' : 'missing');
                ?>
                    <tr data-row-status="<?= esc($rowStatus, 'attr') ?>">
                        <td class="tabular-nums text-secondary-readable"><?= $idx + 1 ?></td>
                        <td class="fw-semibold"><?= esc($mod['title']) ?></td>
                        <td class="text-secondary-readable"><?= esc($mod['category']) ?></td>
                        <td>
                            <?php if ($rowStatus === 'uploaded') : ?>
                                <span class="badge badge-sipeta-ok"><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>Sudah Diunggah</span>
                            <?php elseif ($rowStatus === 'incomplete') : ?>
                                <span class="badge badge-sipeta-warn"><i class="bi bi-exclamation-circle-fill me-1" aria-hidden="true"></i>Belum Ada Detail</span>
                            <?php else : ?>
                                <span class="badge badge-sipeta-danger"><i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i>Belum Diunggah</span>
                            <?php endif; ?>
                        </td>
                        <td class="num-col fw-semibold"><?= esc((string) $mod['record_count']) ?></td>
                        <td class="small text-secondary-readable"><?= esc(tgl_indo($mod['last_update'] ?? null)) ?></td>
                        <?php if ($role === 'admin') : ?>
                            <td class="text-end">
                                <a href="<?= esc($mod['admin_url'], 'attr') ?>" class="btn btn-sm <?= $rowStatus === 'uploaded' ? 'btn-outline-secondary' : 'btn-primary' ?>">
                                    <?= $rowStatus === 'uploaded' ? 'Lihat' : 'Lengkapi' ?>
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <tr id="monitoring-filter-empty" class="d-none">
                    <td colspan="<?= $role === 'admin' ? '7' : '6' ?>" class="text-center py-5 text-secondary-readable">
                        <i class="bi bi-check2-all fs-3 d-block mb-2" aria-hidden="true"></i>
                        Tidak ada modul pada kategori status filter ini untuk tahun <?= esc((string) $tahun) ?>.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
