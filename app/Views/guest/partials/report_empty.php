<div class="sipeta-card p-4 text-center">
    <i class="bi bi-folder2-open fs-2 text-secondary-readable d-block mb-2" aria-hidden="true"></i>
    <h3 class="h6 fw-bold mb-1"><?= esc($title ?? 'Data Belum Tersedia') ?></h3>
    <p class="small text-secondary-readable mb-3"><?= esc($message ?? 'Belum ada dokumen untuk periode yang dipilih.') ?></p>

    <?php if (! empty($availableYears)) : ?>
        <p class="small fw-semibold mb-2">Arsip tersedia pada tahun berikut:</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php foreach ($availableYears as $yr) : ?>
                <button type="button" class="year-pill" data-pick-year="<?= esc((string) $yr, 'attr') ?>">
                    Tahun <?= esc((string) $yr) ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
