<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-1"><?= esc($child) ?></h1>
        <p class="small text-secondary-readable mb-0">Kelola rekap bulanan pengaduan masyarakat, tindak lanjut, dan kategori terlapor.</p>
    </div>
    <button type="button" id="crud-add-btn" class="btn btn-primary">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Data
    </button>
</div>

<div class="alert <?= $statusBulan ? 'alert-sipeta-success' : 'alert-sipeta-warning' ?> mb-3" role="status">
    <i class="bi <?= $statusBulan ? 'bi-check-circle-fill' : 'bi-info-circle-fill' ?> me-2" aria-hidden="true"></i>
    <?= $statusBulan
        ? 'Laporan pengaduan bulan ' . esc($bulanNow) . ' ' . esc((string) $tahunNow) . ' sudah diinput.'
        : 'Laporan pengaduan bulan ' . esc($bulanNow) . ' ' . esc((string) $tahunNow) . ' belum diinput.' ?>
</div>

<div id="sipeta-crud-app" class="sipeta-card overflow-hidden" data-endpoint="<?= esc(base_url('pengaduan'), 'attr') ?>" data-mode="pengaduan">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="crud-search" class="visually-hidden">Cari pengaduan</label>
            <input type="search" id="crud-search" class="form-control" placeholder="Cari bulan, tahun, atau keterangan...">
        </div>
        <span id="crud-page-info" class="small text-secondary-readable">Memuat...</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Bulan</th>
                    <th scope="col">Tahun</th>
                    <th scope="col" class="num-col">Pengaduan</th>
                    <th scope="col" class="num-col">Tindak Lanjut</th>
                    <th scope="col" class="num-col">Hakim</th>
                    <th scope="col" class="num-col">Non-Hakim</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="crud-tbody"></tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-end gap-2">
        <button type="button" id="crud-prev" class="btn btn-sm btn-outline-secondary" disabled>Sebelumnya</button>
        <button type="button" id="crud-next" class="btn btn-sm btn-outline-secondary" disabled>Berikutnya</button>
    </div>
</div>

<div class="modal fade" id="crud-modal" tabindex="-1" aria-labelledby="crud-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="crud-form" novalidate>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="crud-modal-title">Tambah Data Pengaduan</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div id="crud-form-errors" class="alert alert-sipeta-danger d-none" role="alert"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="field-bulan" class="form-label">Bulan</label>
                            <select id="field-bulan" name="bulan" class="form-select" required>
                                <?php foreach ($months as $mName) : ?>
                                    <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="field-tahun" class="form-label">Tahun</label>
                            <input type="number" id="field-tahun" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $tahunNow, 'attr') ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="field-jumlah-pengaduan" class="form-label">Jumlah Pengaduan</label>
                            <input type="number" id="field-jumlah-pengaduan" name="jumlah_pengaduan" class="form-control" min="0" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="field-jumlah-tl" class="form-label">Tindak Lanjut</label>
                            <input type="number" id="field-jumlah-tl" name="jumlah_tindak_lanjut" class="form-control" min="0" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="field-hakim" class="form-label">Hakim</label>
                            <input type="number" id="field-hakim" name="hakim" class="form-control" min="0" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="field-non-hakim" class="form-label">Non-Hakim</label>
                            <input type="number" id="field-non-hakim" name="non_hakim" class="form-control" min="0" value="0" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label for="field-ket" class="form-label">Keterangan</label>
                            <textarea id="field-ket" name="ket" class="form-control" rows="3" maxlength="1000"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="crud-submit-btn" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
