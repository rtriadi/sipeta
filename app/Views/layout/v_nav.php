<?php
$uri      = service('uri');
$seg1     = strtolower((string) $uri->getSegment(1));
$isLogged = session()->get('log') === true;
$role     = (string) (session()->get('role') ?? '');
$userName = (string) (session()->get('nama') ?? 'Pengguna');
$userFoto = basename((string) (session()->get('foto') ?: 'default.png'));
$isActive = static fn (array $segs): bool => in_array($seg1, $segs, true);
?>
<nav class="navbar navbar-expand-lg py-2" aria-label="Navigasi utama">
    <div class="container">
        <a class="sipeta-brand" href="<?= esc(base_url('/'), 'attr') ?>">
            <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="34" height="41" fetchpriority="high">
            <span>
                <span class="sipeta-brand-title">SIPETA</span>
                <span class="sipeta-brand-sub">Pengadilan Agama Gorontalo</span>
            </span>
        </a>

        <button
            class="sipeta-mobile-toggle d-lg-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#sipetaMainNav"
            aria-controls="sipetaMainNav"
            aria-expanded="false"
            aria-label="Buka menu navigasi"
        >
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
            <span>Menu</span>
        </button>

        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="sipetaMainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?= $isActive(['', 'home']) ? 'active' : '' ?>" <?= $isActive(['', 'home']) ? 'aria-current="page"' : '' ?> href="<?= esc(base_url('/'), 'attr') ?>">
                        <i class="bi bi-journal-text" aria-hidden="true"></i> Portal Transparansi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $isActive(['listapi', 'api']) ? 'active' : '' ?>" <?= $isActive(['listapi', 'api']) ? 'aria-current="page"' : '' ?> href="<?= esc(base_url('api/docs'), 'attr') ?>">
                        <i class="bi bi-braces" aria-hidden="true"></i> API v1
                    </a>
                </li>

                <?php if ($isLogged) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= esc(base_url('monitoring'), 'attr') ?>">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i> Panel <?= $role === 'admin' ? 'Admin' : 'Monitoring' ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0 border-top border-lg-0">
                <?php if ($isLogged) : ?>
                    <div class="dropdown w-100 w-lg-auto">
                        <button class="btn btn-outline-secondary dropdown-toggle d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= esc(base_url('uploads/foto/' . $userFoto), 'attr') ?>" alt="" width="24" height="24" class="rounded-circle object-fit-cover">
                            <span><?= esc($userName) ?></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 244px;">
                            <p class="fw-bold mb-0"><?= esc($userName) ?></p>
                            <p class="small text-secondary-readable mb-2"><?= esc((string) (session()->get('jabatan') ?? '')) ?></p>
                            <span class="badge <?= $role === 'admin' ? 'badge-sipeta-ok' : 'badge-sipeta-info' ?> mb-3">
                                Peran: <?= $role === 'admin' ? 'Administrator' : 'Monitoring' ?>
                            </span>
                            <div class="d-grid gap-2">
                                <a class="btn btn-primary btn-sm" href="<?= esc(base_url('monitoring'), 'attr') ?>">
                                    <i class="bi bi-grid-1x2" aria-hidden="true"></i> Buka Workspace
                                </a>
                                <form method="post" action="<?= esc(base_url('auth/logout'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <a class="btn btn-primary w-100 w-lg-auto" href="<?= esc(base_url('auth'), 'attr') ?>">
                        <i class="bi bi-shield-lock" aria-hidden="true"></i> Masuk Petugas
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
