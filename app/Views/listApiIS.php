<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Dokumentasi REST API v1 SIPETA</h1>
        <p class="text-secondary-readable mb-0">
            Spesifikasi OpenAPI 3.1.0 resmi untuk integrasi data keterbukaan informasi Pengadilan Agama Gorontalo.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('api/v1/openapi.yaml'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
            <i class="bi bi-filetype-yml" aria-hidden="true"></i> Unduh OpenAPI 3.1 (YAML)
        </a>
        <a href="<?= esc(base_url('api/v1/reports'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
            <i class="bi bi-braces" aria-hidden="true"></i> Katalog JSON
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="sipeta-card p-3 h-100">
            <h2 class="h6 fw-bold mb-1">Standar Respons &amp; Error</h2>
            <p class="small text-secondary-readable mb-0">
                Sukses memakai <code>application/json</code> dengan amplop <code>data</code>, <code>meta</code>, dan <code>links</code>. Error memakai RFC 9457 <code>application/problem+json</code>.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sipeta-card p-3 h-100">
            <h2 class="h6 fw-bold mb-1">Autentikasi &amp; Rate Limiting</h2>
            <p class="small text-secondary-readable mb-0">
                Endpoint baca publik dibatasi 60 req/menit per IP (300+ req/menit dengan <code>X-API-Key</code>). Endpoint tulis dan admin memakai <code>Authorization: Bearer &lt;token&gt;</code>.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sipeta-card p-3 h-100">
            <h2 class="h6 fw-bold mb-1">Kompatibilitas API Lama</h2>
            <p class="small text-secondary-readable mb-0">
                <code>GET /api?kode=...&amp;tahun=...</code> masih aktif sementara sebagai adapter dengan header <code>Deprecation</code> dan <code>Sunset</code> sampai 31 Des 2026.
            </p>
        </div>
    </div>
</div>

<div class="sipeta-card overflow-hidden mb-4">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h2 class="h5 fw-bold mb-0">Daftar Endpoint Dataset Transparansi (16 Resource)</h2>
        <span class="badge badge-sipeta-ok">GET Publik | POST/PUT/PATCH/DELETE Admin</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Dataset</th>
                    <th scope="col">Endpoint REST API v1</th>
                    <th scope="col">Adapter Lama (Deprecated)</th>
                    <th scope="col" class="text-end">Uji Langsung</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reports as $slug => $rep) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($rep['title']) ?></div>
                            <div class="small text-secondary-readable"><?= esc($rep['category_lbl']) ?></div>
                        </td>
                        <td><code>/api/v1/<?= esc($slug) ?></code></td>
                        <td><code>/api?kode=<?= esc($rep['legacy_kode']) ?></code></td>
                        <td class="text-end">
                            <a href="<?= esc(base_url('api/v1/' . $slug . '?per_page=10'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                Buka JSON
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="p-3 border-bottom">
        <h2 class="h5 fw-bold mb-0">Endpoint Autentikasi, Rating, Monitoring &amp; Administrasi</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-sipeta">
            <thead>
                <tr>
                    <th scope="col">Metode</th>
                    <th scope="col">Path</th>
                    <th scope="col">Akses</th>
                    <th scope="col">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code>/api/v1/auth/login</code></td><td>Publik (Rate-limited)</td><td>Login dan terbitkan Bearer access token</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code>/api/v1/auth/me</code></td><td>Bearer Token</td><td>Ambil profil pengguna yang sedang login</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code>/api/v1/auth/logout</code></td><td>Bearer Token</td><td>Cabut Bearer token saat ini (204 No Content)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code>/api/v1/ratings/summary</code></td><td>Publik</td><td>Ringkasan distribusi dan rata-rata rating</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code>/api/v1/ratings</code></td><td>Publik (1 per IP)</td><td>Kirim penilaian kepuasan masyarakat</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code>/api/v1/monitoring/completeness?tahun=<?= esc(date('Y')) ?></code></td><td>Bearer (Admin / Monitor)</td><td>Status kelengkapan seluruh 16 modul laporan</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code>/api/v1/users</code></td><td>Bearer (Admin)</td><td>Daftar pengguna (tanpa kolom password)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span> / <span class="badge badge-sipeta-info">POST</span></td><td><code>/api/v1/api-keys</code></td><td>Bearer (Admin)</td><td>Daftar dan buat API Key mitra (<code>X-API-Key</code>)</td></tr>
                <tr><td><span class="badge badge-sipeta-info">POST</span></td><td><code>/api/v1/api-keys/{id}/rotate</code></td><td>Bearer (Admin)</td><td>Putar ulang API Key mitra (kunci lama langsung dicabut)</td></tr>
                <tr><td><span class="badge badge-sipeta-ok">GET</span></td><td><code>/api/v1/openapi.yaml</code></td><td>Publik</td><td>Dokumen OpenAPI 3.1.0 mentah</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
