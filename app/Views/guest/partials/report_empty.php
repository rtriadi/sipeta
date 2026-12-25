<div class="sipeta-card p-4 p-md-5 text-center">
    <span class="sipeta-icon-box mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.35rem;" aria-hidden="true">
        <i class="bi bi-folder2-open"></i>
    </span>
    <h3 class="h5 font-display fw-bold mb-1"><?= esc($title ?? 'Data Belum Tersedia') ?></h3>
    <p class="small text-secondary-readable mb-3"><?= esc($message ?? 'Belum ada dokumen untuk periode yang dipilih.') ?></p>

    <?php if (! empty($availableYears)) : ?>
        <p class="small fw-semibold mb-2">Pilih tahun arsip yang tersedia:</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php foreach ($availableYears as $yr) : ?>
                <button type="button" class="year-pill" data-pick-year="<?= esc((string) $yr, 'attr') ?>">
                    Tahun <?= esc((string) $yr) ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
