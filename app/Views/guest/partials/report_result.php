<?php
/** @var array<string, mixed> $result */
$def            = $result['definition'];
$slug           = (string) $def['slug'];
$tahun          = (int) $result['tahun'];
$items          = $result['items'] ?? [];
$availableYears = $result['available_years'] ?? [];
$periodLabel    = 'Tahun ' . $tahun;
?>

<?php if ($items === []) : ?>
    <?= view('guest/partials/report_empty', [
        'title'          => $def['title'] . ' (' . $periodLabel . ')',
        'message'        => 'Belum ada dokumen ' . $def['title'] . ' yang dipublikasikan untuk ' . $periodLabel . '.',
        'availableYears' => $availableYears,
        'slug'           => $slug,
    ]) ?>
<?php else : ?>
    <div class="sipeta-card overflow-hidden">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: var(--sipeta-bg);">
            <div>
                <h3 class="h6 fw-bold mb-0"><?= esc($def['full_title']) ?></h3>
                <p class="small text-secondary-readable mb-0">Periode: <?= esc($periodLabel) ?> &middot; <span class="tabular-nums"><?= esc((string) count($items)) ?> dokumen tersedia</span></p>
            </div>
            <span class="badge badge-sipeta-ok">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i><?= esc($periodLabel) ?>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-sipeta table-hover">
                <thead>
                    <tr>
                        <th scope="col" style="width: 56px;">No</th>
                        <th scope="col">Nama Dokumen</th>
                        <th scope="col" style="width: 170px;">Tanggal Unggah</th>
                        <th scope="col" class="text-end" style="width: 180px;">Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $i => $row) :
                        $safeUrl = safe_external_url((string) ($row['laporan'] ?? ''));
                        $docName = (string) ($row['nama'] ?? $def['title']) . ' Tahun ' . $tahun;
                    ?>
                        <tr>
                            <td class="tabular-nums text-secondary-readable"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc((string) ($row['nama'] ?? '-')) ?></td>
                            <td class="small text-secondary-readable"><?= esc(tgl_indo($row['updated_at'] ?? $row['created_at'] ?? null)) ?></td>
                            <td class="text-end">
                                <?php if ($safeUrl !== null) : ?>
                                    <a
                                        href="<?= esc($safeUrl, 'attr') ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm btn-primary"
                                        aria-label="Buka dokumen <?= esc($docName, 'attr') ?> di tab baru"
                                    >
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Buka Dokumen
                                    </a>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-warn">Tautan tidak valid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
