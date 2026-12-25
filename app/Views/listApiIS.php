<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<section class="sipeta-hero p-4 p-lg-5 mb-4" data-reveal>
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <div class="sipeta-hero-eyebrow">OpenAPI 3.1.0 &middot; RFC 9457</div>
            <h1 class="sipeta-hero-title">Dokumentasi REST API v1 SIPETA</h1>
            <p class="sipeta-hero-subtitle mb-0">
                Antarmuka pemrograman resmi untuk integrasi data transparansi Pengadilan Agama Gorontalo dengan amplop JSON standar, pagination, dan kunci mitra.
            </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="<?= esc(base_url('api/v1/openapi.yaml'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent">
                <i class="bi bi-filetype-yml" aria-hidden="true"></i> Unduh OpenAPI 3.1
            </a>
            <a href="<?= esc(base_url('api/v1/reports'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light">
                <i class="bi bi-braces" aria-hidden="true"></i> Katalog JSON
            </a>
        </div>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-md-4" data-reveal>
        <div class="sipeta-card p-4 h-100 sipeta-lift">
            <span class="sipeta-icon-box mb-3" aria-hidden="true"><i class="bi bi-filetype-json"></i></span>
            <h2 class="h6 fw-bold mb-2">Standar Respons &amp; Error</h2>
            <p class="small text-secondary-readable mb-0">
                Respons sukses memakai <code>application/json</code> dengan amplop <code>data</code>, <code>meta</code>, dan <code>links</code>. Error memakai standar RFC 9457 <code>application/problem+json</code>.
            </p>
        </div>
    </div>
    <div class="col-md-4" data-reveal>
        <div class="sipeta-card p-4 h-100 sipeta-lift">
            <span class="sipeta-icon-box mb-3" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
            <h2 class="h6 fw-bold mb-2">Autentikasi &amp; Rate Limiting</h2>
            <p class="small text-secondary-readable mb-0">
                Akses baca publik dibatasi 60 req/menit per IP (300+ req/menit dengan header <code>X-API-Key</code>). Endpoint tulis dan admin menggunakan <code>Authorization: Bearer &lt;token&gt;</code>.
            </p>
        </div>
    </div>
    <div class="col-md-4" data-reveal>
        <div class="sipeta-card p-4 h-100 sipeta-lift">
            <span class="sipeta-icon-box mb-3" aria-hidden="true"><i class="bi bi-clock-history"></i></span>
            <h2 class="h6 fw-bold mb-2">Kompatibilitas Adapter Lama</h2>
            <p class="small text-secondary-readable mb-0">
                <code>GET /api?kode=...&amp;tahun=...</code> tetap aktif sementara dengan header <code>Deprecation</code> dan <code>Sunset</code> sampai 31 Des 2026.
            </p>
        </div>
    </div>
</div>

<!-- Quick Copy cURL Starter -->
<section class="sipeta-card p-4 mb-4" data-reveal aria-labelledby="quickstart-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 id="quickstart-heading" class="h5 font-display fw-bold mb-0">Uji Cepat via Terminal (cURL)</h2>
            <p class="small text-secondary-readable mb-0">Salin perintah di bawah untuk menguji pengambilan data DIPA secara langsung.</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" data-copy-target="api-quickstart-curl">
            <i class="bi bi-clipboard" aria-hidden="true"></i> Salin Perintah
        </button>
    </div>
    <div class="sipeta-code-box">
        <code id="api-quickstart-curl">curl -s "<?= esc(base_url('api/v1/dipa?per_page=10')) ?>" -H "Accept: application/json"</code>
    </div>
</section>

<!-- Dataset Endpoints with Live Search -->
<div class="sipeta-card overflow-hidden mb-4" data-reveal>
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h5 font-display fw-bold mb-1">Endpoint Dataset Transparansi (<?= esc((string) count($reports)) ?> Resource)</h2>
            <p class="small text-secondary-readable mb-0">GET terbuka untuk publik; POST, PUT, PATCH, dan DELETE khusus Bearer Admin.</p>
        </div>
        <div style="min-width: 240px;">
            <label for="api-docs-search" class="visually-hidden">Cari endpoint dataset</label>
            <input type="search" id="api-docs-search" class="form-control" placeholder="Cari dataset atau path...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 52px;">No</th>
                    <th scope="col">Dataset</th>
                    <th scope="col">Endpoint REST API v1</th>
                    <th scope="col">Adapter Lama (Deprecated)</th>
                    <th scope="col" class="text-end">Uji Langsung</th>
                </tr>
            </thead>
            <tbody id="api-docs-tbody">
                <?php $no = 1; foreach ($reports as $slug => $rep) :
                    $hay = $rep['title'] . ' ' . $rep['category_lbl'] . ' ' . $slug . ' ' . $rep['legacy_kode'];
                ?>
                    <tr data-endpoint-row="<?= esc($hay, 'attr') ?>">
                        <td class="tabular-nums text-secondary-readable"><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($rep['title']) ?></div>
                            <div class="small text-secondary-readable"><?= esc($rep['category_lbl']) ?></div>
                        </td>
                        <td><code class="font-mono-code">/api/v1/<?= esc($slug) ?></code></td>
                        <td><code class="font-mono-code text-secondary-readable">/api?kode=<?= esc($rep['legacy_kode']) ?></code></td>
                        <td class="text-end">
                            <a href="<?= esc(base_url('api/v1/' . $slug . '?per_page=10'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> JSON
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr id="api-docs-empty" class="d-none">
                    <td colspan="5" class="text-center py-4 text-secondary-readable">Tidak ada endpoint yang cocok dengan kata kunci tersebut.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- System, Auth, Monitoring, & API Keys Endpoints -->
<div class="sipeta-card overflow-hidden" data-reveal>
    <div class="p-3 p-md-4 border-bottom">
        <h2 class="h5 font-display fw-bold mb-0">Endpoint Autentikasi, Rating, Monitoring &amp; Administrasi</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-sipeta">
            <thead>
                <tr>
                    <th scope="col" style="width: 140px;">Metode</th>
                    <th scope="col">Path</th>
                    <th scope="col">Akses</th>
                    <th scope="col">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code class="font-mono-code">/api/v1/auth/login</code></td><td>Publik (Rate-limited)</td><td>Login dan terbitkan Bearer access token</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code class="font-mono-code">/api/v1/auth/me</code></td><td>Bearer Token</td><td>Ambil profil pengguna yang sedang login</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code class="font-mono-code">/api/v1/auth/logout</code></td><td>Bearer Token</td><td>Cabut Bearer token saat ini (204 No Content)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code class="font-mono-code">/api/v1/ratings/summary</code></td><td>Publik</td><td>Ringkasan distribusi dan rata-rata rating</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code class="font-mono-code">/api/v1/ratings</code></td><td>Publik (1 per IP)</td><td>Kirim penilaian kepuasan masyarakat</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code class="font-mono-code">/api/v1/monitoring/completeness?tahun=<?= esc(date('Y')) ?></code></td><td>Bearer (Admin / Monitor)</td><td>Status kelengkapan seluruh <?= esc((string) count($reports)) ?> modul laporan</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code class="font-mono-code">/api/v1/users</code></td><td>Bearer (Admin)</td><td>Daftar pengguna (tanpa kolom password)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span> <span class="badge badge-sipeta-info">POST</span></td><td><code class="font-mono-code">/api/v1/api-keys</code></td><td>Bearer (Admin)</td><td>Daftar dan buat API Key mitra (<code>X-API-Key</code>)</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code class="font-mono-code">/api/v1/api-keys/{id}/rotate</code></td><td>Bearer (Admin)</td><td>Putar ulang API Key mitra (kunci lama langsung dicabut)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code class="font-mono-code">/api/v1/openapi.yaml</code></td><td>Publik</td><td>Dokumen spesifikasi OpenAPI 3.1.0 mentah</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
