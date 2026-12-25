<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="sipeta-auth-shell">
    <!-- Left Institutional Showcase Panel -->
    <section class="sipeta-auth-brand" aria-label="Identitas SIPETA Pengadilan Agama Gorontalo">
        <div>
            <a href="<?= esc(base_url('/'), 'attr') ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-4" style="color: var(--sipeta-gold-on-dark); font-size: 0.88rem; font-weight: 600;">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Portal Publik
            </a>

            <div class="d-flex align-items-center gap-3 mb-4" data-reveal>
                <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="60" height="72" fetchpriority="high">
                <div>
                    <div class="sipeta-hero-eyebrow mb-1">Pengadilan Agama Gorontalo</div>
                    <h1 class="h2 font-display fw-bold text-white mb-0">SIPETA</h1>
                </div>
            </div>

            <p class="fs-5 font-display mb-4" style="color: #FFFFFF; max-width: 34ch; line-height: 1.35;" data-reveal>
                Sistem Informasi Pelaporan Transparansi dan Pemantauan Keterbukaan Informasi Publik.
            </p>

            <div class="d-grid gap-3 mt-4 d-none d-lg-grid" style="max-width: 460px;">
                <div class="sipeta-auth-pillar" data-reveal>
                    <i class="bi bi-folder-check" aria-hidden="true"></i>
                    <div>
                        <div class="fw-semibold text-white small">15 Kategori Dokumen Terstruktur</div>
                        <div class="small" style="color: var(--sipeta-hero-muted);">Kelola DIPA, RKA-KL, Realisasi Anggaran, Keuangan Perkara, SAKIP, hingga LHKPN dari satu ruang kerja.</div>
                    </div>
                </div>
                <div class="sipeta-auth-pillar" data-reveal>
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <div>
                        <div class="fw-semibold text-white small">Monitoring Kelengkapan Real-Time</div>
                        <div class="small" style="color: var(--sipeta-hero-muted);">Pantau status publikasi seluruh modul laporan tahunan beserta rincian unggahan secara akurat.</div>
                    </div>
                </div>
                <div class="sipeta-auth-pillar" data-reveal>
                    <i class="bi bi-key" aria-hidden="true"></i>
                    <div>
                        <div class="fw-semibold text-white small">Integrasi REST API v1 &amp; Kunci Mitra</div>
                        <div class="small" style="color: var(--sipeta-hero-muted);">Terbitkan API Key terenkripsi SHA-256 dengan pengaturan kuota rate-limit dan rotasi kunci langsung.</div>
                    </div>
                </div>
            </div>
        </div>

        <p class="small mb-0 mt-4 d-none d-lg-block" style="color: var(--sipeta-hero-muted);">
            &copy; <?= esc(date('Y')) ?> Pengadilan Agama Gorontalo. Akses khusus petugas berwenang.
        </p>
    </section>

    <!-- Right Clean Sign-In Panel -->
    <section class="sipeta-auth-form-col" aria-labelledby="login-heading">
        <div class="sipeta-auth-card" data-reveal>
            <div class="mb-4">
                <span class="badge badge-sipeta-ok mb-2">Panel Administrasi &amp; Monitoring</span>
                <h2 id="login-heading" class="h3 font-display fw-bold mb-1">Masuk ke Akun Petugas</h2>
                <p class="small text-secondary-readable mb-0">Gunakan username dan password yang terdaftar pada SIPETA.</p>
            </div>

            <div id="sipeta-live-alerts" aria-live="polite">
                <?php if ($msg = session()->getFlashdata('success')) : ?>
                    <div class="alert alert-sipeta-success alert-dismissible fade show" role="status">
                        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc((string) $msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                    </div>
                <?php endif; ?>

                <?php if ($err = session()->getFlashdata('error')) : ?>
                    <div class="alert alert-sipeta-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc((string) $err) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                    </div>
                <?php endif; ?>

                <?php $errors = session()->getFlashdata('errors'); ?>
                <?php if (is_array($errors) && $errors !== []) : ?>
                    <div class="alert alert-sipeta-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $fieldErr) : ?>
                                <li><?= esc((string) $fieldErr) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                    </div>
                <?php endif; ?>
            </div>

            <form action="<?= esc(base_url('auth/cek_login'), 'attr') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="login-username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary-readable"><i class="bi bi-person" aria-hidden="true"></i></span>
                        <input
                            type="text"
                            id="login-username"
                            name="username"
                            class="form-control"
                            value="<?= esc((string) old('username'), 'attr') ?>"
                            placeholder="Masukkan username Anda"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="login-password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary-readable"><i class="bi bi-lock" aria-hidden="true"></i></span>
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-toggle-password="login-password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk ke Workspace
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <a href="<?= esc(base_url('api/docs'), 'attr') ?>" class="link-secondary text-decoration-none small">
                    <i class="bi bi-braces me-1" aria-hidden="true"></i> Butuh integrasi data? Buka Dokumentasi API v1
                </a>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
