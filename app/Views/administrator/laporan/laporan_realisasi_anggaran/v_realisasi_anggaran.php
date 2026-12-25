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
        <p class="small text-secondary-readable mb-0">Kelola periode bulanan Realisasi Anggaran dan unggah rincian belanja via Excel.</p>
    </div>
    <button type="button" id="crud-add-btn" class="btn btn-primary">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Periode
    </button>
</div>

<div class="alert <?= $statusBulan ? 'alert-sipeta-success' : 'alert-sipeta-warning' ?> mb-3" role="status">
    <i class="bi <?= $statusBulan ? 'bi-check-circle-fill' : 'bi-info-circle-fill' ?> me-2" aria-hidden="true"></i>
    <?= $statusBulan
        ? 'Realisasi Anggaran bulan ' . esc($bulanNow) . ' ' . esc((string) $tahunNow) . ' sudah dibuat.'
        : 'Realisasi Anggaran bulan ' . esc($bulanNow) . ' ' . esc((string) $tahunNow) . ' belum dibuat.' ?>
</div>

<div
    id="sipeta-crud-app"
    class="sipeta-card overflow-hidden"
    data-endpoint="<?= esc(base_url('realisasianggaran'), 'attr') ?>"
    data-detail-url="<?= esc(base_url('realisasianggaran/detail'), 'attr') ?>"
    data-mode="realisasi_anggaran"
>
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="col-12 col-sm-6 col-md-4">
            <label for="crud-search" class="visually-hidden">Cari realisasi anggaran</label>
            <input type="search" id="crud-search" class="form-control" placeholder="Cari bulan, tahun, atau satuan kerja...">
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
                    <th scope="col">Satuan Kerja</th>
                    <th scope="col">K / L</th>
                    <th scope="col">Unit Organisasi</th>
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
                    <h2 class="modal-title fs-5" id="crud-modal-title">Tambah Periode Realisasi Anggaran</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div id="crud-form-errors" class="alert alert-sipeta-danger d-none" role="alert"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="ra-bulan" class="form-label">Bulan</label>
                            <select id="ra-bulan" name="bulan" class="form-select" required>
                                <?php foreach ($months as $mName) : ?>
                                    <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="ra-tahun" class="form-label">Tahun</label>
                            <input type="number" id="ra-tahun" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $tahunNow, 'attr') ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <label for="ra-satker" class="form-label">Satuan Kerja</label>
                            <input type="text" id="ra-satker" name="satuan_kerja" class="form-control" value="PENGADILAN AGAMA GORONTALO" maxlength="255" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="ra-kl" class="form-label">Kementerian / Lembaga</label>
                            <input type="text" id="ra-kl" name="k_l" class="form-control" value="005 - MAHKAMAH AGUNG" maxlength="255" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="ra-unit" class="form-label">Unit Organisasi</label>
                            <input type="text" id="ra-unit" name="unit_organisasi" class="form-control" value="01 - BADAN URUSAN ADMINISTRASI" maxlength="255" required>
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
