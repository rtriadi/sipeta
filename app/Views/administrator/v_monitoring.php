<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php
$modules  = $summary['modules'] ?? [];
$uploaded = (int) ($summary['uploaded_modules'] ?? 0);
$total    = (int) ($summary['total_modules'] ?? 0);
$percent  = (float) ($summary['completion_percent'] ?? 0.0);
$role     = (string) (session()->get('role') ?? '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Monitoring Kelengkapan Laporan Tahun <?= esc((string) $tahun) ?></h1>
        <p class="text-secondary-readable mb-0">
            Pantau status publikasi seluruh <?= esc((string) $total) ?> jenis laporan transparansi secara akurat berdasarkan rincian yang terunggah.
        </p>
    </div>

    <form method="get" action="<?= esc(base_url('monitoring'), 'attr') ?>" class="d-flex align-items-end gap-2">
        <div>
            <label for="monitoring-tahun" class="form-label small mb-1">Pilih Tahun</label>
            <input type="number" id="monitoring-tahun" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $tahun, 'attr') ?>" style="width: 120px;">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel" aria-hidden="true"></i> Tampilkan
        </button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="sipeta-card p-3">
            <span class="small text-secondary-readable d-block">Sudah Terunggah Lengkap</span>
            <span class="h3 fw-bold text-success mb-0"><?= esc((string) $uploaded) ?> / <?= esc((string) $total) ?> Modul</span>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="sipeta-card p-3">
            <span class="small text-secondary-readable d-block">Belum Lengkap / Kosong</span>
            <span class="h3 fw-bold mb-0"><?= esc((string) ($total - $uploaded)) ?> Modul</span>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="sipeta-card p-3">
            <span class="small text-secondary-readable d-block mb-1">Persentase Kelengkapan</span>
            <div class="d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height: 10px;" role="progressbar" aria-label="Persentase kelengkapan laporan" aria-valuenow="<?= esc((string) round($percent), 'attr') ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar bg-success" style="width: <?= esc((string) $percent, 'attr') ?>%"></div>
                </div>
                <span class="fw-bold"><?= esc(number_format($percent, 1)) ?>%</span>
            </div>
        </div>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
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
            <tbody>
                <?php foreach ($modules as $idx => $mod) : ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td class="fw-semibold"><?= esc($mod['title']) ?></td>
                        <td><?= esc($mod['category']) ?></td>
                        <td>
                            <?php if ($mod['status'] === 'uploaded') : ?>
                                <span class="badge badge-sipeta-ok"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Sudah Diunggah</span>
                            <?php elseif ($mod['status'] === 'incomplete') : ?>
                                <span class="badge badge-sipeta-warn"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Belum Ada Detail</span>
                            <?php else : ?>
                                <span class="badge badge-sipeta-danger"><i class="bi bi-x-circle me-1" aria-hidden="true"></i>Belum Diunggah</span>
                            <?php endif; ?>
                        </td>
                        <td class="num-col fw-semibold"><?= esc((string) $mod['record_count']) ?></td>
                        <td><?= esc(tgl_indo($mod['last_update'] ?? null)) ?></td>
                        <?php if ($role === 'admin') : ?>
                            <td class="text-end">
                                <a href="<?= esc($mod['admin_url'], 'attr') ?>" class="btn btn-sm btn-outline-primary">
                                    Kelola
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
