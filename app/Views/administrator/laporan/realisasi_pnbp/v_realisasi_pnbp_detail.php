<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('realisasipnbp'), 'attr') ?>">Realisasi PNBP</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($parentRow['semester'] . ' ' . $parentRow['tahun']) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0"><?= esc($child) ?></h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('realisasipnbp'), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
        <a href="<?= esc(base_url('uploads/format_excel/format_realisasi_pnbp.xlsx'), 'attr') ?>" class="btn btn-outline-primary" download>
            <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Format Excel
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-import-pnbp">
            <i class="bi bi-upload" aria-hidden="true"></i> Impor Excel
        </button>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">MAP</th>
                    <th scope="col">Uraian Jenis PNBP</th>
                    <th scope="col" class="num-col">Umum (Rp)</th>
                    <th scope="col" class="num-col">Fungsional (Rp)</th>
                    <th scope="col" class="num-col">Jumlah (Rp)</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)) : ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary-readable">
                            Belum ada rincian Realisasi PNBP. Klik Impor Excel untuk mengunggah data.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($details as $idx => $r) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($r['map']) ?></td>
                            <td><?= esc($r['uraian_jenis_pnbp']) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['umum'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['fungsional'])) ?></td>
                            <td class="num-col fw-semibold"><?= esc(format_rupiah($r['jumlah'])) ?></td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('realisasipnbp/delete/' . $r['id']), 'attr') ?>"
                                    data-confirm-message="Hapus baris PNBP <?= esc($r['uraian_jenis_pnbp'], 'attr') ?>?"
                                >
                                    <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (! empty($details)) : ?>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="3">Total Penerimaan PNBP</td>
                        <td class="num-col"><?= esc(format_rupiah($summary['umum'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['fungsional'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['jumlah'] ?? 0)) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="modal fade" id="modal-import-pnbp" tabindex="-1" aria-labelledby="modal-import-pnbp-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('realisasipnbp/importExcel'), 'attr') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_realisasi_pnbp" value="<?= esc((string) $parentRow['id'], 'attr') ?>">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modal-import-pnbp-title">Impor Excel Realisasi PNBP</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <label for="pnbp-fileexcel" class="form-label">Pilih File Excel (.xls atau .xlsx)</label>
                    <input type="file" id="pnbp-fileexcel" name="fileexcel" class="form-control" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                    <div class="form-text">Impor baru akan menggantikan rincian sebelumnya pada semester ini agar data tetap bersih.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Mulai Impor</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
