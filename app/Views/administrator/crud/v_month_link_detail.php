<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="<?= esc(base_url($route), 'attr') ?>"><?= esc($label) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Tahun <?= esc((string) $parentRow['tahun']) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0"><?= esc($child) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= esc(base_url($route), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
        <button
            type="button"
            class="btn btn-primary"
            data-edit-modal="detail-form-modal"
            data-action="<?= esc(base_url($route . '/tambah'), 'attr') ?>"
            data-modal-title="Tambah Dokumen <?= esc($label, 'attr') ?>"
            data-record='<?= esc(json_encode(['id' => '', $fkField => $parentRow['id'], 'bulan' => 'Januari', 'laporan' => '']), 'attr') ?>'
        >
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Dokumen
        </button>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col">Bulan</th>
                    <th scope="col">Dokumen</th>
                    <th scope="col" class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)) : ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-secondary-readable">
                            Belum ada laporan bulanan untuk tahun <?= esc((string) $parentRow['tahun']) ?>.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($details as $idx => $row) :
                        $safeUrl = safe_external_url((string) ($row['laporan'] ?? ''));
                    ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['bulan']) ?></td>
                            <td>
                                <?php if ($safeUrl !== null) : ?>
                                    <a href="<?= esc($safeUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Buka Laporan <?= esc($row['bulan']) ?>
                                    </a>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-warn">Tautan tidak valid</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-edit-modal="detail-form-modal"
                                    data-action="<?= esc(base_url($route . '/ubah'), 'attr') ?>"
                                    data-modal-title="Ubah Dokumen <?= esc($label, 'attr') ?>"
                                    data-record="<?= esc((string) json_encode(['id' => $row['id'], $fkField => $parentRow['id'], 'bulan' => $row['bulan'], 'laporan' => $row['laporan']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                >
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url($route . '/hapus/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus dokumen bulan <?= esc($row['bulan'], 'attr') ?>?"
                                >
                                    <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="detail-form-modal" tabindex="-1" aria-labelledby="detail-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url($route . '/tambah'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <input type="hidden" name="<?= esc($fkField, 'attr') ?>" value="<?= esc((string) $parentRow['id'], 'attr') ?>">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="detail-modal-title">Tambah Dokumen <?= esc($label) ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="detail-bulan" class="form-label">Bulan</label>
                        <select id="detail-bulan" name="bulan" class="form-select" required>
                            <?php foreach ($months as $mName) : ?>
                                <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="detail-laporan" class="form-label">Tautan Dokumen (URL HTTPS)</label>
                        <input type="url" id="detail-laporan" name="laporan" class="form-control" maxlength="255" placeholder="https://drive.google.com/file/d/..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
