<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php
$activeTab   = $activeTab ?? 'laporan';
$defaultSlug = 'dipa';
$defaultRep  = $reports[$defaultSlug] ?? reset($reports);
$totalAll    = 0;
foreach ($catalogStats as $st) {
    $totalAll += (int) ($st['total'] ?? 0);
}
$ratingTotal = (int) ($ratingSummary['total'] ?? 0);
$ratingAvg   = (float) ($ratingSummary['average'] ?? 0.0);

$slugIcons = [
    'dipa'               => 'bi-file-earmark-ruled',
    'rkakl'              => 'bi-clipboard2-data',
    'neraca'             => 'bi-bank',
    'calk'               => 'bi-journal-bookmark',
    'realisasi-anggaran' => 'bi-bar-chart-line',
    'realisasi-pnbp'     => 'bi-cash-stack',
    'keuangan'           => 'bi-wallet2',
    'biaya-perkara'      => 'bi-receipt',
    'keuangan-perkara'   => 'bi-file-earmark-spreadsheet',
    'informasi-publik'   => 'bi-megaphone',
    'pengaduan'          => 'bi-chat-square-text',
    'tahunan'            => 'bi-calendar2-check',
    'lkjip'              => 'bi-award',
    'aset-inventaris'    => 'bi-boxes',
    'lhkpn'              => 'bi-shield-check',
    'lhkasn'             => 'bi-person-vcard',
];
?>

<!-- Editorial Hero with Instant Search & Live Institutional Metrics -->
<section class="sipeta-hero p-4 p-lg-5 mb-4" data-reveal>
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <div class="sipeta-hero-eyebrow">Keterbukaan Informasi Publik Resmi</div>
            <h1 class="sipeta-hero-title">Portal Transparansi Pengadilan Agama Gorontalo</h1>
            <p class="sipeta-hero-subtitle mb-4">
                Telusuri dokumen anggaran DIPA, realisasi belanja, keuangan perkara, akuntabilitas SAKIP, hingga kepatuhan LHKPN secara langsung.
            </p>

            <div class="sipeta-hero-search">
                <label for="portal-quick-search" class="visually-hidden">Cari kategori laporan transparansi</label>
                <i class="bi bi-search sipeta-hero-search-icon" aria-hidden="true"></i>
                <input
                    type="search"
                    id="portal-quick-search"
                    class="sipeta-hero-search-input"
                    placeholder="Cari laporan: DIPA, LHKPN, Keuangan Perkara, Pengaduan..."
                    autocomplete="off"
                >
                <kbd id="portal-quick-search-kbd" class="sipeta-hero-search-kbd d-none d-sm-inline" aria-hidden="true">/</kbd>
                <button
                    type="button"
                    id="portal-quick-search-clear"
                    class="sipeta-hero-search-clear d-none"
                    aria-label="Hapus kata kunci pencarian"
                >
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sipeta-hero-metrics">
                <div class="sipeta-hero-metric">
                    <span class="sipeta-hero-metric-val" data-countup="<?= esc((string) $totalAll, 'attr') ?>"><?= esc(number_format($totalAll, 0, ',', '.')) ?></span>
                    <span class="sipeta-hero-metric-lbl">Arsip Terpublikasi</span>
                </div>
                <div class="sipeta-hero-metric">
                    <span class="sipeta-hero-metric-val" data-countup="<?= esc((string) count($reports), 'attr') ?>"><?= esc((string) count($reports)) ?></span>
                    <span class="sipeta-hero-metric-lbl">Jenis Laporan</span>
                </div>
                <div class="sipeta-hero-metric">
                    <?php if ($ratingTotal > 0) : ?>
                        <span class="sipeta-hero-metric-val" data-countup="<?= esc(number_format($ratingAvg, 1, '.', ''), 'attr') ?>" data-decimals="1" data-suffix="/5"><?= esc(number_format($ratingAvg, 1, ',', '.')) ?>/5</span>
                        <span class="sipeta-hero-metric-lbl"><?= esc((string) $ratingTotal) ?> Penilaian</span>
                    <?php else : ?>
                        <span class="sipeta-hero-metric-val">Publik</span>
                        <span class="sipeta-hero-metric-lbl">Akses Terbuka</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="sipeta-portal" data-base-url="<?= esc(rtrim(base_url('/'), '/'), 'attr') ?>">
    <!-- Segmented Mode Switch -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-reveal>
        <ul class="nav sipeta-segmented" id="portalTabs" role="tablist">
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
                    <i class="bi bi-folder2-open" aria-hidden="true"></i>
                    <span>Dokumen Transparansi</span>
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
                    <i class="bi bi-star-half" aria-hidden="true"></i>
                    <span>Penilaian Masyarakat</span>
                    <?php if ($ratingTotal > 0) : ?>
                        <span class="badge badge-sipeta-ok"><?= esc(number_format($ratingAvg, 1)) ?>/5</span>
                    <?php endif; ?>
                </button>
            </li>
        </ul>

        <a href="<?= esc(base_url('api/docs'), 'attr') ?>" class="btn btn-outline-secondary btn-sm d-none d-md-inline-flex">
            <i class="bi bi-braces" aria-hidden="true"></i> Integrasi REST API v1
        </a>
    </div>

    <div class="tab-content" id="portalTabsContent">
        <!-- TAB 1: MASTER-DETAIL DOCUMENT WORKBENCH -->
        <div class="tab-pane fade <?= $activeTab !== 'rating' ? 'show active' : '' ?>" id="pane-laporan" role="tabpanel" aria-labelledby="tab-laporan-btn">
            <div class="row g-4 align-items-start">
                <!-- Left Column (4/12): Sticky Categorized Directory Rail (Visible on Desktop; Auto-Shows on Mobile Search) -->
                <aside id="portal-directory-aside" class="col-12 col-lg-4 d-none d-lg-block" aria-label="Direktori kategori laporan">
                    <div class="sipeta-directory-rail" data-reveal>
                        <div class="p-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h2 class="h6 fw-bold mb-0">Direktori Laporan</h2>
                                <span class="small text-secondary-readable tabular-nums"><?= esc((string) count($reports)) ?> kategori</span>
                            </div>
                            <div class="sipeta-cat-chips" role="group" aria-label="Saring kelompok laporan">
                                <button type="button" class="sipeta-cat-chip is-active" data-category-filter="all" aria-pressed="true">Semua</button>
                                <button type="button" class="sipeta-cat-chip" data-category-filter="keuangan" aria-pressed="false">Keuangan</button>
                                <button type="button" class="sipeta-cat-chip" data-category-filter="perkara_publik" aria-pressed="false">Perkara</button>
                                <button type="button" class="sipeta-cat-chip" data-category-filter="kinerja_kepatuhan" aria-pressed="false">Kinerja</button>
                            </div>
                        </div>

                        <div class="sipeta-directory-scroll">
                            <?php foreach ($grouped as $catKey => $group) : ?>
                                <div class="sipeta-dir-group" data-report-group="<?= esc($catKey, 'attr') ?>">
                                    <div class="sipeta-dir-group-title"><?= esc($group['label']) ?></div>
                                    <?php foreach ($group['items'] as $item) :
                                        $slug      = (string) $item['slug'];
                                        $stat      = $catalogStats[$slug] ?? ['total' => 0, 'latest_year' => null];
                                        $isDef     = $slug === $defaultSlug;
                                        $iconClass = $slugIcons[$slug] ?? 'bi-file-earmark-text';
                                        $searchHay = $item['title'] . ' ' . $item['full_title'] . ' ' . $item['description'] . ' ' . $item['category_lbl'];
                                    ?>
                                        <button
                                            type="button"
                                            class="sipeta-dir-item <?= $isDef ? 'is-selected' : '' ?>"
                                            data-slug="<?= esc($slug, 'attr') ?>"
                                            data-period="<?= esc((string) $item['period_type'], 'attr') ?>"
                                            data-full-title="<?= esc((string) $item['full_title'], 'attr') ?>"
                                            data-category-label="<?= esc((string) $item['category_lbl'], 'attr') ?>"
                                            data-description="<?= esc((string) $item['description'], 'attr') ?>"
                                            data-search-text="<?= esc($searchHay, 'attr') ?>"
                                            aria-pressed="<?= $isDef ? 'true' : 'false' ?>"
                                        >
                                            <span class="sipeta-icon-box" aria-hidden="true">
                                                <i class="bi <?= esc($iconClass, 'attr') ?>"></i>
                                            </span>
                                            <span class="min-w-0 flex-grow-1">
                                                <span class="d-block fw-semibold text-truncate"><?= esc($item['title']) ?></span>
                                                <span class="d-block small text-secondary-readable tabular-nums">
                                                    <?= esc((string) $stat['total']) ?> arsip
                                                    <?= $stat['latest_year'] ? ' &middot; ' . esc((string) $stat['latest_year']) : '' ?>
                                                </span>
                                            </span>
                                            <i class="bi bi-chevron-right sipeta-dir-chevron" aria-hidden="true"></i>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>

                            <div id="portal-search-empty" class="p-4 text-center d-none">
                                <i class="bi bi-search fs-4 text-secondary-readable d-block mb-2" aria-hidden="true"></i>
                                <p class="small fw-semibold mb-1">Kategori tidak ditemukan</p>
                                <p class="small text-secondary-readable mb-3">Coba kata kunci lain seperti DIPA, LHKPN, atau Pengaduan.</p>
                                <button type="button" id="portal-search-reset" class="btn btn-sm btn-outline-primary">Reset Pencarian</button>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Right Column (8/12): Active Document Workspace (Immediately Visible Above the Fold) -->
                <div class="col-12 col-lg-8" id="portal-workspace">
                    <!-- Workspace Header & Inline Period Toolbar -->
                    <section id="filter-panel" class="sipeta-workspace-toolbar p-3 p-md-4 mb-3" aria-labelledby="active-report-title" data-reveal>
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <span id="active-report-category" class="badge badge-sipeta-ok mb-2"><?= esc((string) ($defaultRep['category_lbl'] ?? 'Keuangan & Anggaran')) ?></span>
                                <h2 id="active-report-title" class="h4 font-display fw-bold mb-1"><?= esc((string) ($defaultRep['full_title'] ?? 'Daftar Isian Pelaksanaan Anggaran (DIPA)')) ?></h2>
                                <p id="active-report-desc" class="small text-secondary-readable mb-0"><?= esc((string) ($defaultRep['description'] ?? '')) ?></p>
                            </div>
                            <a
                                id="active-report-api-link"
                                href="<?= esc(base_url('api/v1/' . $defaultSlug), 'attr') ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary flex-shrink-0"
                            >
                                <i class="bi bi-braces" aria-hidden="true"></i> JSON API v1
                            </a>
                        </div>

                        <!-- Mobile/Tablet Category Picker (Hidden on Desktop where Sticky Rail handles selection without duplication) -->
                        <div class="d-lg-none mb-3">
                            <label for="filter-laporan" class="form-label">Pilih Jenis Laporan</label>
                            <select id="filter-laporan" name="laporan" class="form-select">
                                <?php foreach ($grouped as $group) : ?>
                                    <optgroup label="<?= esc($group['label'], 'attr') ?>">
                                        <?php foreach ($group['items'] as $rep) : ?>
                                            <option
                                                value="<?= esc((string) $rep['slug'], 'attr') ?>"
                                                data-period="<?= esc((string) $rep['period_type'], 'attr') ?>"
                                                data-full-title="<?= esc((string) $rep['full_title'], 'attr') ?>"
                                                data-category-label="<?= esc((string) $rep['category_lbl'], 'attr') ?>"
                                                data-description="<?= esc((string) $rep['description'], 'attr') ?>"
                                                <?= $rep['slug'] === $defaultSlug ? 'selected' : '' ?>
                                            >
                                                <?= esc($rep['title']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Quick Available Year Chips -->
                        <div class="pt-3 border-top">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <span class="small fw-semibold text-secondary-readable">Pilih Tahun Arsip Tersedia:</span>
                            </div>
                            <div id="year-pills" class="d-flex flex-wrap gap-2 mb-3" aria-label="Pilih tahun tersedia"></div>

                            <!-- Compact Inline Filter Controls -->
                            <div class="row g-2 align-items-end">
                                <div class="col-6 col-sm-3">
                                    <label for="filter-tahun" class="form-label small mb-1">Tahun Kustom</label>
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

                                <div class="col-6 col-sm-4 d-none" id="wrap-bulan">
                                    <label for="filter-bulan" class="form-label small mb-1">Bulan</label>
                                    <select id="filter-bulan" name="bulan" class="form-select">
                                        <option value="">Semua Bulan</option>
                                        <?php foreach ($months as $mName) : ?>
                                            <option value="<?= esc($mName, 'attr') ?>"><?= esc($mName) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-6 col-sm-4 d-none" id="wrap-semester">
                                    <label for="filter-semester" class="form-label small mb-1">Semester</label>
                                    <select id="filter-semester" name="semester" class="form-select">
                                        <option value="">Semua Semester</option>
                                        <option value="Semester I">Semester I</option>
                                        <option value="Semester II">Semester II</option>
                                    </select>
                                </div>

                                <div class="col-6 col-sm-auto ms-sm-auto">
                                    <button type="button" id="btn-cari-laporan" class="btn btn-primary w-100">
                                        <i class="bi bi-search" aria-hidden="true"></i> Tampilkan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Document Results Canvas -->
                    <section id="report-result-container" aria-live="polite" aria-label="Hasil pencarian laporan">
                        <div class="sipeta-skeleton-card" role="status">
                            <span class="visually-hidden">Memuat data laporan...</span>
                            <div class="sipeta-skeleton-line mb-3" style="width: 55%; height: 18px;"></div>
                            <div class="d-grid gap-3">
                                <div class="sipeta-skeleton-line" style="width: 100%; height: 42px;"></div>
                                <div class="sipeta-skeleton-line" style="width: 100%; height: 42px;"></div>
                                <div class="sipeta-skeleton-line" style="width: 90%; height: 42px;"></div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>

        <!-- TAB 2: PENILAIAN MASYARAKAT -->
        <div class="tab-pane fade <?= $activeTab === 'rating' ? 'show active' : '' ?>" id="pane-rating" role="tabpanel" aria-labelledby="tab-rating-btn">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="sipeta-card p-4 p-md-5 h-100">
                        <span class="badge badge-sipeta-warn mb-2">Partisipasi Publik</span>
                        <h2 class="h4 font-display fw-bold mb-1">Kirim Penilaian Layanan SIPETA</h2>
                        <p class="small text-secondary-readable mb-4">
                            Masukan Anda membantu Pengadilan Agama Gorontalo meningkatkan kualitas keterbukaan informasi publik.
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

                            <fieldset class="mb-4">
                                <legend class="form-label fs-6 mb-2">Tingkat Kepuasan Anda</legend>
                                <div class="sipeta-star-picker mb-2" data-star-picker>
                                    <?php
                                    $oldScore = (int) (old('rating') ?: 0);
                                    $starDescs = [
                                        1 => '1 bintang - Sangat Kurang',
                                        2 => '2 bintang - Kurang',
                                        3 => '3 bintang - Cukup',
                                        4 => '4 bintang - Baik',
                                        5 => '5 bintang - Sangat Baik',
                                    ];
                                    foreach ($starDescs as $score => $desc) :
                                    ?>
                                        <label class="sipeta-star-option" aria-label="<?= esc($desc, 'attr') ?>">
                                            <input
                                                type="radio"
                                                name="rating"
                                                value="<?= $score ?>"
                                                <?= $oldScore === $score ? 'checked' : '' ?>
                                                required
                                            >
                                            <span class="sipeta-star-btn" data-star-val="<?= $score ?>">
                                                <i class="bi bi-star" aria-hidden="true"></i>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <div id="star-picker-label" class="sipeta-star-label" aria-live="polite">Pilih 1 sampai 5 bintang</div>
                            </fieldset>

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
                    <div class="sipeta-card p-4 p-md-5 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 border-bottom">
                            <div>
                                <span class="small text-secondary-readable fw-semibold d-block">Indeks Kepuasan Portal</span>
                                <div class="d-flex align-items-baseline gap-2">
                                    <span class="display-5 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-primary);">
                                        <?= esc(number_format($ratingAvg, 2, ',', '.')) ?>
                                    </span>
                                    <span class="text-secondary-readable fw-semibold">/ 5,00</span>
                                </div>
                            </div>
                            <div class="text-sm-end">
                                <span class="badge badge-sipeta-ok fs-6 px-3 py-2">
                                    <i class="bi bi-people-fill me-1" aria-hidden="true"></i>
                                    <?= esc((string) $ratingTotal) ?> Responden
                                </span>
                            </div>
                        </div>

                        <!-- Animated Horizontal Distribution Bars -->
                        <div class="d-grid gap-2 mb-4">
                            <?php
                            $labels = [
                                5 => '5 Bintang (Sangat Baik)',
                                4 => '4 Bintang (Baik)',
                                3 => '3 Bintang (Cukup)',
                                2 => '2 Bintang (Kurang)',
                                1 => '1 Bintang (Sangat Kurang)',
                            ];
                            foreach ($labels as $score => $lbl) :
                                $cnt = (int) ($ratingSummary['counts'][$score] ?? 0);
                                $pct = $ratingTotal > 0 ? round(($cnt / $ratingTotal) * 100, 1) : 0;
                            ?>
                                <div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-semibold"><?= esc($lbl) ?></span>
                                        <span class="text-secondary-readable tabular-nums"><?= esc((string) $cnt) ?> (<?= esc((string) $pct) ?>%)</span>
                                    </div>
                                    <div class="sipeta-dist-bar" role="progressbar" aria-label="<?= esc($lbl, 'attr') ?>" aria-valuenow="<?= esc((string) round($pct), 'attr') ?>" aria-valuemin="0" aria-valuemax="100">
                                        <div class="sipeta-dist-fill" data-bar-fill="<?= esc((string) $pct, 'attr') ?>"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="height: 210px;">
                            <canvas id="rating-chart-canvas" role="img" aria-label="Grafik batang distribusi penilaian kepuasan masyarakat dari nilai 1 sampai 5"></canvas>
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
