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
        <h1 class="h3 fw-bold mb-0">Data Jabatan</h1>
    </div>
    <button
        type="button"
        class="btn btn-primary"
        data-edit-modal="jabatan-modal"
        data-action="<?= esc(base_url('jabatan/save'), 'attr') ?>"
        data-modal-title="Tambah Jabatan"
        data-record='{"id":"","nama":"","level":"1","kode":""}'
    >
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Jabatan
    </button>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col">Nama Jabatan</th>
                    <th scope="col">Level</th>
                    <th scope="col">Atasan Langsung</th>
                    <th scope="col" class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jabatan)) : ?>
                    <tr><td colspan="5" class="text-center py-4 text-secondary-readable">Belum ada data jabatan.</td></tr>
                <?php else : ?>
                    <?php foreach ($jabatan as $idx => $row) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td>Level <?= esc((string) $row['level']) ?></td>
                            <td><?= esc((string) ($row['kode'] ?: '-')) ?></td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-edit-modal="jabatan-modal"
                                    data-action="<?= esc(base_url('jabatan/update'), 'attr') ?>"
                                    data-modal-title="Ubah Jabatan"
                                    data-record="<?= esc((string) json_encode(['id' => $row['id'], 'nama' => $row['nama'], 'level' => (string) $row['level'], 'kode' => $row['kode'] ?? ''], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                >
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('jabatan/delete/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus jabatan <?= esc($row['nama'], 'attr') ?>?"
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

<div class="modal fade" id="jabatan-modal" tabindex="-1" aria-labelledby="jabatan-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('jabatan/save'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="jabatan-modal-title">Tambah Jabatan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="j-nama" class="form-label">Nama Jabatan</label>
                        <input type="text" id="j-nama" name="nama" class="form-control" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="j-level" class="form-label">Level Jabatan (0-9)</label>
                        <input type="number" id="j-level" name="level" class="form-control" min="0" max="9" value="1" required>
                    </div>
                    <div class="mb-0">
                        <label for="j-kode" class="form-label">Atasan Langsung (Opsional)</label>
                        <input type="text" id="j-kode" name="kode" class="form-control" list="atasan-options" maxlength="255">
                        <datalist id="atasan-options">
                            <?php foreach ($jabatan as $opt) : ?>
                                <option value="<?= esc($opt['nama'], 'attr') ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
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
