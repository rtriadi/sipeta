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
        <h1 class="h3 fw-bold mb-1">Penilaian Masyarakat</h1>
        <p class="small text-secondary-readable mb-0">
            Total <?= esc((string) ($summary['total'] ?? 0)) ?> responden dengan rata-rata <?= esc(number_format((float) ($summary['average'] ?? 0), 2)) ?> / 5.
        </p>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">IP Address</th>
                    <th scope="col">Nama Responden</th>
                    <th scope="col">Nilai</th>
                    <th scope="col">Saran / Masukan</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rating)) : ?>
                    <tr><td colspan="6" class="text-center py-4 text-secondary-readable">Belum ada penilaian masyarakat yang masuk.</td></tr>
                <?php else : ?>
                    <?php foreach ($rating as $idx => $row) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><code><?= esc($row['ip']) ?></code></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td><span class="badge badge-sipeta-ok"><?= esc((string) $row['rating']) ?> / 5</span></td>
                            <td><?= esc((string) ($row['keterangan'] ?: '-')) ?></td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-edit-modal="rating-modal"
                                    data-action="<?= esc(base_url('rating/update'), 'attr') ?>"
                                    data-modal-title="Ubah Penilaian"
                                    data-record="<?= esc((string) json_encode(['id' => $row['id'], 'ip' => $row['ip'], 'nama' => $row['nama'], 'rating' => (string) $row['rating'], 'keterangan' => $row['keterangan'] ?? ''], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                >
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('rating/delete/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus penilaian dari <?= esc($row['nama'], 'attr') ?>?"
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

<div class="modal fade" id="rating-modal" tabindex="-1" aria-labelledby="rating-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('rating/update'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="rating-modal-title">Ubah Penilaian</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="r-ip" class="form-label">IP Address</label>
                        <input type="text" id="r-ip" name="ip" class="form-control" maxlength="45" required>
                    </div>
                    <div class="mb-3">
                        <label for="r-nama" class="form-label">Nama Responden</label>
                        <input type="text" id="r-nama" name="nama" class="form-control" maxlength="120" required>
                    </div>
                    <div class="mb-3">
                        <label for="r-nilai" class="form-label">Nilai (1-5)</label>
                        <select id="r-nilai" name="rating" class="form-select" required>
                            <option value="5">5 - Sangat Baik</option>
                            <option value="4">4 - Baik</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Sangat Kurang</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="r-ket" class="form-label">Saran / Masukan</label>
                        <textarea id="r-ket" name="keterangan" class="form-control" rows="3" maxlength="1000"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
