<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0">Data Pangkat &amp; Golongan</h1>
    </div>
    <button
        type="button"
        class="btn btn-primary"
        data-edit-modal="pangkat-modal"
        data-action="<?= esc(base_url('pangkatgol/save'), 'attr') ?>"
        data-modal-title="Tambah Pangkat / Golongan"
        data-record='{"id":"","nama":""}'
    >
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Pangkat
    </button>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col">Pangkat / Golongan</th>
                    <th scope="col" class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pangkatgol)) : ?>
                    <tr><td colspan="3" class="text-center py-4 text-secondary-readable">Belum ada data pangkat dan golongan.</td></tr>
                <?php else : ?>
                    <?php foreach ($pangkatgol as $idx => $row) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-edit-modal="pangkat-modal"
                                    data-action="<?= esc(base_url('pangkatgol/update'), 'attr') ?>"
                                    data-modal-title="Ubah Pangkat / Golongan"
                                    data-record="<?= esc((string) json_encode(['id' => $row['id'], 'nama' => $row['nama']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                >
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('pangkatgol/delete/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus pangkat/golongan <?= esc($row['nama'], 'attr') ?>?"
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

<div class="modal fade" id="pangkat-modal" tabindex="-1" aria-labelledby="pangkat-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('pangkatgol/save'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="pangkat-modal-title">Tambah Pangkat / Golongan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <label for="pg-nama" class="form-label">Nama Pangkat / Golongan</label>
                    <input type="text" id="pg-nama" name="nama" class="form-control" maxlength="255" placeholder="Contoh: Penata Muda / III a" required>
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
