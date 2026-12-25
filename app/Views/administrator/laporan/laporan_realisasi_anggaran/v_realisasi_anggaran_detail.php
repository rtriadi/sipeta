<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('realisasianggaran'), 'attr') ?>">Realisasi Anggaran</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($parentRow['bulan'] . ' ' . $parentRow['tahun']) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-1"><?= esc($child) ?></h1>
        <p class="small text-secondary-readable mb-0">
            <?= esc($parentRow['satuan_kerja']) ?> | <?= esc($parentRow['k_l']) ?> | <?= esc($parentRow['unit_organisasi']) ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('realisasianggaran'), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
        </a>
        <a href="<?= esc(base_url('uploads/format_excel/format_realisasi_anggaran.xlsx'), 'attr') ?>" class="btn btn-outline-primary" download>
            <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Format Excel
        </a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-import-ra">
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
                    <th scope="col">Uraian Belanja</th>
                    <th scope="col" class="num-col">Pagu DIPA (Rp)</th>
                    <th scope="col" class="num-col">s.d. Bulan Lalu (Rp)</th>
                    <th scope="col" class="num-col">%</th>
                    <th scope="col" class="num-col">Bulan Ini (Rp)</th>
                    <th scope="col" class="num-col">%</th>
                    <th scope="col" class="num-col">s.d. Bulan Ini (Rp)</th>
                    <th scope="col" class="num-col">%</th>
                    <th scope="col" class="num-col">Sisa Dana (Rp)</th>
                    <th scope="col" class="num-col">%</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)) : ?>
                    <tr>
                        <td colspan="12" class="text-center py-4 text-secondary-readable">
                            Belum ada rincian realisasi anggaran. Klik Impor Excel untuk mengunggah data.
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($details as $idx => $r) : ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><?= esc($r['uraian_belanja']) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['pagu_dipa'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_lalu_rp'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_lalu_persen'])) ?>%</td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_bulan_ini_rp'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_bulan_ini_persen'])) ?>%</td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_ini_rp'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['realisasi_sd_bulan_ini_persen'])) ?>%</td>
                            <td class="num-col"><?= esc(format_rupiah($r['sisa_dana_sd_bulan_ini_rp'])) ?></td>
                            <td class="num-col"><?= esc(format_rupiah($r['sisa_dana_sd_bulan_ini_persen'])) ?>%</td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    data-confirm-action="<?= esc(base_url('realisasianggaran/delete/' . $r['id']), 'attr') ?>"
                                    data-confirm-message="Hapus baris belanja <?= esc($r['uraian_belanja'], 'attr') ?>?"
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
                        <td colspan="2">Total (Persentase Terbobot)</td>
                        <td class="num-col"><?= esc(format_rupiah($summary['pagu_dipa'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_lalu_rp'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_lalu_persen'] ?? 0)) ?>%</td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_bulan_ini_rp'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_bulan_ini_persen'] ?? 0)) ?>%</td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_ini_rp'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['realisasi_sd_bulan_ini_persen'] ?? 0)) ?>%</td>
                        <td class="num-col"><?= esc(format_rupiah($summary['sisa_dana_sd_bulan_ini_rp'] ?? 0)) ?></td>
                        <td class="num-col"><?= esc(format_rupiah($summary['sisa_dana_sd_bulan_ini_persen'] ?? 0)) ?>%</td>
                        <td></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="modal fade" id="modal-import-ra" tabindex="-1" aria-labelledby="modal-import-ra-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('realisasianggaran/importExcel'), 'attr') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_realisasi_anggaran" value="<?= esc((string) $parentRow['id'], 'attr') ?>">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="modal-import-ra-title">Impor Excel Realisasi Anggaran</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <label for="ra-fileexcel" class="form-label">Pilih File Excel (.xls atau .xlsx)</label>
                    <input type="file" id="ra-fileexcel" name="fileexcel" class="form-control" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                    <div class="form-text">Impor baru akan menggantikan rincian sebelumnya pada periode ini secara aman agar tidak terjadi duplikasi.</div>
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
