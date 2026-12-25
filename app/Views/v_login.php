<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="sipeta-card p-4 p-md-5">
            <div class="text-center mb-4">
                <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="72" height="87" fetchpriority="high" class="mb-3">
                <h1 class="h4 fw-bold mb-1">Masuk ke Panel SIPETA</h1>
                <p class="small text-secondary-readable mb-0">Pengadilan Agama Gorontalo</p>
            </div>

            <form action="<?= esc(base_url('auth/cek_login'), 'attr') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="login-username" class="form-label">Username</label>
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

                <div class="mb-4">
                    <label for="login-password" class="form-label">Password</label>
                    <div class="input-group">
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
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <a href="<?= esc(base_url('/'), 'attr') ?>" class="link-secondary text-decoration-none small">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Portal Transparansi Publik
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
