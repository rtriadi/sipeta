<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('lhkpn'), 'attr') ?>">LHKPN</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tahun <?= esc((string) $parentRow['tahun']) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0"><?= esc($child) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= esc(base_url('lhkpn'), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
        <button
            type="button"
            class="btn btn-primary"
            data-edit-modal="lhkpn-detail-modal"
            data-action="<?= esc(base_url('lhkpn/tambah'), 'attr') ?>"
            data-modal-title="Tambah Bukti LHKPN Pejabat"
            data-record='<?= esc(json_encode(['id' => '', 'id_lhkpn' => $parentRow['id'], 'nama' => '', 'jabatan' => '', 'laporan' => '']), 'attr') ?>'
        >
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Data
        </button>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col">Nama Pejabat</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Bukti LHKPN</th>
                    <th scope="col" class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)) : ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary-readable">
                            Belum ada data LHKPN pejabat untuk tahun <?= esc((string) $parentRow['tahun']) ?>.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($details as $idx => $row) :
                        $safeUrl = safe_external_url((string) ($row['laporan'] ?? ''));
                    ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td><?= esc($row['jabatan']) ?></td>
                            <td>
                                <?php if ($safeUrl !== null) : ?>
                                    <a href="<?= esc($safeUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Buka Bukti
                                    </a>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-warn">Tautan tidak valid</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-edit-modal="lhkpn-detail-modal"
                                    data-action="<?= esc(base_url('lhkpn/ubah'), 'attr') ?>"
                                    data-modal-title="Ubah Bukti LHKPN Pejabat"
                                    data-record="<?= esc((string) json_encode(['id' => $row['id'], 'id_lhkpn' => $parentRow['id'], 'nama' => $row['nama'], 'jabatan' => $row['jabatan'], 'laporan' => $row['laporan']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                >
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('lhkpn/hapus/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus data LHKPN milik <?= esc($row['nama'], 'attr') ?>?"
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

<div class="modal fade" id="lhkpn-detail-modal" tabindex="-1" aria-labelledby="lhkpn-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('lhkpn/tambah'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <input type="hidden" name="id_lhkpn" value="<?= esc((string) $parentRow['id'], 'attr') ?>">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="lhkpn-modal-title">Tambah Bukti LHKPN</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lhkpn-nama" class="form-label">Nama Pejabat</label>
                        <input type="text" id="lhkpn-nama" name="nama" class="form-control" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="lhkpn-jabatan" class="form-label">Jabatan</label>
                        <input type="text" id="lhkpn-jabatan" name="jabatan" class="form-control" list="daftar-jabatan" maxlength="255" required>
                        <datalist id="daftar-jabatan">
                            <?php foreach ($jabatan as $j) : ?>
                                <option value="<?= esc($j['nama'], 'attr') ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="mb-0">
                        <label for="lhkpn-laporan" class="form-label">Tautan Bukti LHKPN (URL HTTPS)</label>
                        <input type="url" id="lhkpn-laporan" name="laporan" class="form-control" maxlength="255" placeholder="https://drive.google.com/file/d/..." required>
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
