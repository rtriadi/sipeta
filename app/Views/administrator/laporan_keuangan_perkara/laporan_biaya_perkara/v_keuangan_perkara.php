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
        <h1 class="h3 fw-bold mb-1"><?= esc($child) ?></h1>
        <p class="small text-secondary-readable mb-0">Impor rincian transaksi keuangan perkara dari template Excel (.xls / .xlsx).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('uploads/format_excel/format_keuangan_perkara.xlsx'), 'attr') ?>" class="btn btn-outline-primary" download>
            <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Unduh Format Excel
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-import-kp">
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
                    <th scope="col">Periode</th>
                    <th scope="col" class="num-col">Saldo Awal</th>
                    <th scope="col" class="num-col">Penerimaan</th>
                    <th scope="col" class="num-col">Biaya Panggilan</th>
                    <th scope="col" class="num-col">PNBP Pendaftaran</th>
                    <th scope="col" class="num-col">Saldo Akhir</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($keuangan_perkara)) : ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-secondary-readable">
                            Belum ada data Keuangan Perkara. Gunakan tombol Impor Excel untuk menambahkan data.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($keuangan_perkara as $idx => $row) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= esc($row['bulan'] . ' ' . $row['tahun']) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($row['saldo_awal'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($row['penerimaan'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($row['biaya_panggilan'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($row['pnbp_biaya_pendaftaran'])) ?></td>
                            <td class="num-col fw-semibold"><?= esc(format_rupiah($row['saldo_akhir'])) ?></td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('keuanganperkara/destroy/' . $row['id']), 'attr') ?>"
                                    data-confirm-message="Hapus data Keuangan Perkara periode <?= esc($row['bulan'] . ' ' . $row['tahun'], 'attr') ?>?"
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

<div class="modal fade" id="modal-import-kp" tabindex="-1" aria-labelledby="modal-import-kp-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('keuanganperkara/importExcel'), 'attr') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modal-import-kp-title">Impor Excel Keuangan Perkara</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <label for="kp-fileexcel" class="form-label">Pilih File Excel (.xls atau .xlsx)</label>
                    <input type="file" id="kp-fileexcel" name="fileexcel" class="form-control" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                    <div class="form-text">Ukuran maksimal 2 MB. Periode bulan dan tahun yang sama akan diperbarui otomatis.</div>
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
