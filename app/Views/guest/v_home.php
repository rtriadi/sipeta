<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php
$activeTab = $activeTab ?? 'laporan';
$defaultSlug = 'dipa';
$totalAll = 0;
foreach ($catalogStats as $st) {
    $totalAll += (int) ($st['total'] ?? 0);
}
?>

<section class="sipeta-hero rounded-3 p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-2">Portal Transparansi Pengadilan Agama Gorontalo</h1>
            <p class="mb-0">
                Akses langsung dokumen anggaran, laporan keuangan, kinerja SAKIP, kepatuhan LHKPN/LHKASN, dan layanan informasi publik dalam satu tempat.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-inline-flex flex-column align-items-lg-end gap-1">
                <span class="small opacity-75">Total Arsip Terpublikasi</span>
                <span class="h3 fw-bold mb-0"><?= esc(number_format($totalAll, 0, ',', '.')) ?> Dokumen</span>
                <span class="small opacity-75"><?= esc((string) count($reports)) ?> Kategori Transparansi</span>
            </div>
        </div>
    </div>
</section>

<div id="sipeta-portal" data-base-url="<?= esc(rtrim(base_url('/'), '/'), 'attr') ?>">
    <ul class="nav nav-tabs mb-4" id="portalTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button
                class="nav-link <?= $activeTab !== 'rating' ? 'active' : '' ?>"
                id="tab-laporan-btn"
                data-bs-toggle="tab"
                data-bs-target="#pane-laporan"
                type="button"
                role="tab"
                aria-controls="pane-laporan"
                aria-selected="<?= $activeTab !== 'rating' ? 'true' : 'false' ?>"
            >
                <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i> Dokumen Transparansi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button
                class="nav-link <?= $activeTab === 'rating' ? 'active' : '' ?>"
                id="tab-rating-btn"
                data-bs-toggle="tab"
                data-bs-target="#pane-rating"
                type="button"
                role="tab"
                aria-controls="pane-rating"
                aria-selected="<?= $activeTab === 'rating' ? 'true' : 'false' ?>"
            >
                <i class="bi bi-star-half me-1" aria-hidden="true"></i> Penilaian Masyarakat
                <?php if (($ratingSummary['total'] ?? 0) > 0) : ?>
                    <span class="badge badge-sipeta-ok ms-1"><?= esc(number_format((float) $ratingSummary['average'], 1)) ?>/5</span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="portalTabsContent">
        <!-- TAB 1: DOKUMEN TRANSPARANSI -->
        <div class="tab-pane fade <?= $activeTab !== 'rating' ? 'show active' : '' ?>" id="pane-laporan" role="tabpanel" aria-labelledby="tab-laporan-btn">
            <section class="mb-4" aria-labelledby="heading-katalog">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 id="heading-katalog" class="h5 fw-bold mb-0">Pilih Kategori Laporan</h2>
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="Saring kelompok laporan">
                        <button type="button" class="btn btn-sm btn-primary" data-category-filter="all" aria-pressed="true">Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-category-filter="keuangan" aria-pressed="false">Keuangan</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-category-filter="perkara_publik" aria-pressed="false">Perkara &amp; Publik</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-category-filter="kinerja_kepatuhan" aria-pressed="false">Kinerja &amp; Kepatuhan</button>
                    </div>
                </div>

                <?php foreach ($grouped as $catKey => $group) : ?>
                    <div class="mb-3" data-report-group="<?= esc($catKey, 'attr') ?>">
                        <h3 class="h6 text-secondary-readable fw-semibold mb-2"><?= esc($group['label']) ?></h3>
                        <div class="row g-2">
                            <?php foreach ($group['items'] as $item) :
                                $slug   = (string) $item['slug'];
                                $stat   = $catalogStats[$slug] ?? ['total' => 0, 'latest_year' => null];
                                $isDef  = $slug === $defaultSlug;
                            ?>
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <button
                                        type="button"
                                        class="sipeta-report-card <?= $isDef ? 'is-selected' : '' ?>"
                                        data-slug="<?= esc($slug, 'attr') ?>"
                                        aria-pressed="<?= $isDef ? 'true' : 'false' ?>"
                                    >
                                        <span class="fw-bold"><?= esc($item['title']) ?></span>
                                        <span class="small text-secondary-readable d-flex justify-content-between w-100">
                                            <span><?= esc((string) $stat['total']) ?> arsip</span>
                                            <span><?= $stat['latest_year'] ? 'Terbaru ' . esc((string) $stat['latest_year']) : 'Belum ada data' ?></span>
                                        </span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- Filter Panel -->
            <section id="filter-panel" class="sipeta-card p-3 p-md-4 mb-4" aria-labelledby="heading-filter">
                <h2 id="heading-filter" class="h6 fw-bold mb-3">Filter Dokumen</h2>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="filter-laporan" class="form-label">Jenis Laporan</label>
                        <select id="filter-laporan" name="laporan" class="form-select">
                            <?php foreach ($reports as $slug => $rep) : ?>
                                <option
                                    value="<?= esc($slug, 'attr') ?>"
                                    data-period="<?= esc($rep['period_type'], 'attr') ?>"
                                    <?= $slug === $defaultSlug ? 'selected' : '' ?>
                                >
                                    <?= esc($rep['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <label for="filter-tahun" class="form-label">Tahun</label>
                        <input
                            type="number"
                            id="filter-tahun"
                            name="tahun"
                            class="form-control"
                            min="2000"
                            max="2100"
                            value="<?= esc(date('Y'), 'attr') ?>"
                        >
                    </div>

                    <div class="col-6 col-md-3 d-none" id="wrap-bulan">
                        <label for="filter-bulan" class="form-label">Bulan</label>
                        <select id="filter-bulan" name="bulan" class="form-select">
                            <option value="">Semua Bulan</option>
                            <?php foreach ($months as $mName) : ?>
                                <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-6 col-md-3 d-none" id="wrap-semester">
                        <label for="filter-semester" class="form-label">Semester</label>
                        <select id="filter-semester" name="semester" class="form-select">
                            <option value="">Semua Semester</option>
                            <option value="Semester I">Semester I</option>
                            <option value="Semester II">Semester II</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <button type="button" id="btn-cari-laporan" class="btn btn-primary w-100">
                            <i class="bi bi-search" aria-hidden="true"></i> Tampilkan Laporan
                        </button>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <span class="small fw-semibold text-secondary-readable d-block mb-2">Tahun yang tersedia:</span>
                    <div id="year-pills" class="d-flex flex-wrap gap-2" aria-label="Pilih tahun tersedia"></div>
                </div>
            </section>

            <!-- Results -->
            <section id="report-result-container" aria-live="polite" aria-label="Hasil pencarian laporan">
                <div class="sipeta-card p-4 text-center text-secondary-readable">
                    Memuat data laporan...
                </div>
            </section>
        </div>

        <!-- TAB 2: PENILAIAN MASYARAKAT -->
        <div class="tab-pane fade <?= $activeTab === 'rating' ? 'show active' : '' ?>" id="pane-rating" role="tabpanel" aria-labelledby="tab-rating-btn">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sipeta-card p-4 h-100">
                        <h2 class="h5 fw-bold mb-1">Kirim Penilaian Layanan SIPETA</h2>
                        <p class="small text-secondary-readable mb-4">
                            Masukan Anda membantu Pengadilan Agama Gorontalo meningkatkan keterbukaan informasi publik.
                        </p>

                        <form action="<?= esc(base_url('home/submit_rating'), 'attr') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="rating-nama" class="form-label">Nama Lengkap</label>
                                <input
                                    type="text"
                                    id="rating-nama"
                                    name="nama"
                                    class="form-control"
                                    value="<?= esc((string) old('nama'), 'attr') ?>"
                                    placeholder="Masukkan nama lengkap Anda"
                                    maxlength="120"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="rating-nilai" class="form-label">Tingkat Kepuasan</label>
                                <select id="rating-nilai" name="rating" class="form-select" required>
                                    <option value="">Pilih penilaian Anda</option>
                                    <option value="5" <?= old('rating') === '5' ? 'selected' : '' ?>>5 - Sangat Baik</option>
                                    <option value="4" <?= old('rating') === '4' ? 'selected' : '' ?>>4 - Baik</option>
                                    <option value="3" <?= old('rating') === '3' ? 'selected' : '' ?>>3 - Cukup</option>
                                    <option value="2" <?= old('rating') === '2' ? 'selected' : '' ?>>2 - Kurang</option>
                                    <option value="1" <?= old('rating') === '1' ? 'selected' : '' ?>>1 - Sangat Kurang</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="rating-keterangan" class="form-label">Saran dan Masukan (Opsional)</label>
                                <textarea
                                    id="rating-keterangan"
                                    name="keterangan"
                                    class="form-control"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Tuliskan saran atau masukan untuk perbaikan portal ini"
                                ><?= esc((string) old('keterangan')) ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send" aria-hidden="true"></i> Kirim Penilaian
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="sipeta-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 fw-bold mb-0">Distribusi Penilaian Masyarakat</h2>
                            <span class="badge badge-sipeta-ok">
                                Rata-rata <?= esc(number_format((float) ($ratingSummary['average'] ?? 0), 2)) ?> / 5
                                (<?= esc((string) ($ratingSummary['total'] ?? 0)) ?> responden)
                            </span>
                        </div>

                        <div style="height: 240px;" class="mb-4">
                            <canvas id="rating-chart-canvas" role="img" aria-label="Grafik batang distribusi penilaian kepuasan masyarakat dari nilai 1 sampai 5"></canvas>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-sipeta">
                                <thead>
                                    <tr>
                                        <th scope="col">Kategori Nilai</th>
                                        <th scope="col" class="num-col">Jumlah Responden</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $labels = [5 => '5 (Sangat Baik)', 4 => '4 (Baik)', 3 => '3 (Cukup)', 2 => '2 (Kurang)', 1 => '1 (Sangat Kurang)'];
                                    foreach ($labels as $score => $lbl) :
                                    ?>
                                        <tr>
                                            <td><?= esc($lbl) ?></td>
                                            <td class="num-col fw-semibold"><?= esc((string) ($ratingSummary['counts'][$score] ?? 0)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
<script src="<?= esc(base_url('assets/js/sipeta-portal.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
