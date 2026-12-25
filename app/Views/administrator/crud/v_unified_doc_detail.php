<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item"><a href="<?= esc(base_url($route), 'attr') ?>" class="text-decoration-none"><?= esc($label) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Tahun <?= esc((string) $parentRow['tahun']) ?></li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="h3 font-display fw-bold mb-0"><?= esc($child) ?></h1>
            <span class="badge badge-sipeta-ok tabular-nums"><?= esc((string) count($details)) ?> Dokumen</span>
        </div>
        <p class="small text-secondary-readable mb-0">
            Tambahkan nama dokumen dan tautan Google Drive (atau URL publik HTTPS) untuk <?= esc($fullTitle) ?> tahun <?= esc((string) $parentRow['tahun']) ?>.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url($route), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Daftar Tahun
        </a>
        <button
            type="button"
            class="btn btn-primary"
            data-edit-modal="doc-form-modal"
            data-action="<?= esc(base_url($route . '/tambah'), 'attr') ?>"
            data-modal-title="Tambah Dokumen <?= esc($label . ' ' . $parentRow['tahun'], 'attr') ?>"
            data-record="<?= esc((string) json_encode(['id' => '', 'id_laporan_tahun' => $parentRow['id'], 'nama' => '', 'laporan' => ''], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
        >
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Dokumen
        </button>
    </div>
</div>

<div class="sipeta-card overflow-hidden" data-reveal>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 56px;">No</th>
                    <th scope="col">Nama Dokumen</th>
                    <th scope="col">Tautan Google Drive / Dokumen</th>
                    <th scope="col">Diperbarui</th>
                    <th scope="col" class="text-end" style="width: 196px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)) : ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <span class="sipeta-icon-box mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.35rem;" aria-hidden="true">
                                <i class="bi bi-file-earmark-plus"></i>
                            </span>
                            <p class="fw-bold mb-1">Belum ada dokumen untuk tahun <?= esc((string) $parentRow['tahun']) ?>.</p>
                            <p class="small text-secondary-readable mb-0">
                                Klik tombol <strong>Tambah Dokumen</strong> di kanan atas lalu masukkan nama dokumen dan tautan Google Drive.
                            </p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($details as $idx => $row) :
                        $safeUrl = safe_external_url((string) ($row['laporan'] ?? ''));
                    ?>
                        <tr>
                            <td class="tabular-nums text-secondary-readable"><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td>
                                <?php if ($safeUrl !== null) : ?>
                                    <a href="<?= esc($safeUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Buka Tautan
                                    </a>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-warn">Tautan tidak valid</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-secondary-readable"><?= esc(tgl_indo($row['updated_at'] ?? $row['created_at'] ?? null)) ?></td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-edit-modal="doc-form-modal"
                                        data-action="<?= esc(base_url($route . '/ubah'), 'attr') ?>"
                                        data-modal-title="Ubah Dokumen <?= esc($label, 'attr') ?>"
                                        data-record="<?= esc((string) json_encode(['id' => $row['id'], 'id_laporan_tahun' => $parentRow['id'], 'nama' => $row['nama'], 'laporan' => $row['laporan']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                    >
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger"
                                        data-confirm-action="<?= esc(base_url($route . '/hapus/' . $row['id']), 'attr') ?>"
                                        data-confirm-title="Konfirmasi Penghapusan"
                                        data-confirm-label="Ya, Hapus Dokumen"
                                        data-confirm-variant="btn-danger"
                                        data-confirm-message="Hapus dokumen &quot;<?= esc($row['nama'], 'attr') ?>&quot; dari tahun <?= esc((string) $parentRow['tahun'], 'attr') ?>?"
                                    >
                                        <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Single Reusable Add/Edit Document Modal (Name + Google Drive Link Only) -->
<div class="modal fade" id="doc-form-modal" tabindex="-1" aria-labelledby="doc-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url($route . '/tambah'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <input type="hidden" name="id_laporan_tahun" value="<?= esc((string) $parentRow['id'], 'attr') ?>">
                <div class="modal-header">
                    <h2 class="modal-title fs-5 fw-bold" id="doc-modal-title">Tambah Dokumen</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="doc-nama" class="form-label">Nama Dokumen</label>
                        <input
                            type="text"
                            id="doc-nama"
                            name="nama"
                            class="form-control"
                            maxlength="255"
                            placeholder="Contoh: <?= esc($label . ' Semester I / Bulan Januari ' . $parentRow['tahun'], 'attr') ?>"
                            required
                        >
                    </div>
                    <div class="mb-0">
                        <label for="doc-laporan" class="form-label">Tautan Google Drive / URL Dokumen</label>
                        <input
                            type="url"
                            id="doc-laporan"
                            name="laporan"
                            class="form-control"
                            maxlength="500"
                            placeholder="https://drive.google.com/file/d/..."
                            required
                        >
                        <div class="form-text">Tempel tautan berbagi Google Drive (pastikan akses dapat dilihat publik) atau URL HTTPS lainnya.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg" aria-hidden="true"></i> Simpan Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

