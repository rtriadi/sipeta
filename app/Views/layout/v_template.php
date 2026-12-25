<?php
$uri      = service('uri');
$seg1     = strtolower((string) $uri->getSegment(1));
$isLogged = session()->get('log') === true;
$role     = (string) (session()->get('role') ?? '');
$userName = (string) (session()->get('nama') ?? 'Pengguna');
$userJob  = (string) (session()->get('jabatan') ?? '');
$userFoto = basename((string) (session()->get('foto') ?: 'default.png'));

$isAuthPage   = $seg1 === 'auth';
$publicSegs   = ['', 'home', 'listapi', 'api', 'informasi', 'auth'];
$isAdminShell = $isLogged && ! in_array($seg1, $publicSegs, true);
$pageHeading  = (string) ($child ?? $title ?? 'Panel SIPETA');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-name" content="<?= esc(csrf_token(), 'attr') ?>">
    <meta name="csrf-token" content="<?= esc(csrf_hash(), 'attr') ?>">
    <title><?= esc($title ?? 'SIPETA - Pengadilan Agama Gorontalo') ?></title>
    <link rel="icon" type="image/png" href="<?= esc(base_url('assets/img/favicon-32.png'), 'attr') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= esc(base_url('assets/css/sipeta.css'), 'attr') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <?php if ($isAuthPage) : ?>
        <main id="main-content" class="flex-grow-1">
            <?= $this->renderSection('content') ?>
        </main>

    <?php elseif ($isAdminShell) : ?>
        <div class="sipeta-admin-layout">
            <!-- Desktop Collapsible Sidebar -->
            <aside class="sipeta-sidebar" aria-label="Menu panel administrasi">
                <div class="sipeta-sidebar-header">
                    <a class="sipeta-brand" href="<?= esc(base_url('monitoring'), 'attr') ?>">
                        <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="28" height="34">
                        <span class="sipeta-brand-text">
                            <span class="sipeta-brand-title" style="font-size: 1.08rem;">SIPETA</span>
                            <span class="sipeta-brand-sub">PA Gorontalo</span>
                        </span>
                    </a>
                </div>

                <?= $this->include('layout/v_admin_sidebar') ?>
            </aside>

            <!-- Mobile Offcanvas Navigation Drawer (R-03, R-26, R-39) -->
            <div class="offcanvas offcanvas-start" tabindex="-1" id="sipetaMobileDrawer" aria-labelledby="sipetaMobileDrawerLabel" style="width: 288px;">
                <div class="offcanvas-header border-bottom">
                    <a class="sipeta-brand" id="sipetaMobileDrawerLabel" href="<?= esc(base_url('monitoring'), 'attr') ?>">
                        <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="30" height="36">
                        <span>
                            <span class="sipeta-brand-title">SIPETA</span>
                            <span class="sipeta-brand-sub">PA Gorontalo</span>
                        </span>
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu navigasi"></button>
                </div>
                <div class="offcanvas-body p-0 d-flex flex-column">
                    <?= $this->include('layout/v_admin_sidebar') ?>
                </div>
            </div>

            <!-- Main Workspace Column -->
            <div class="sipeta-admin-main">
                <header class="sipeta-admin-topbar">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <!-- Mobile Drawer Trigger (Explicitly Labeled) -->
                        <button
                            type="button"
                            class="sipeta-mobile-toggle d-lg-none"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#sipetaMobileDrawer"
                            aria-controls="sipetaMobileDrawer"
                            aria-label="Buka menu navigasi"
                        >
                            <i class="bi bi-list fs-5" aria-hidden="true"></i>
                            <span>Menu</span>
                        </button>

                        <!-- Desktop Sidebar Rail Collapse Trigger -->
                        <button
                            type="button"
                            id="sipeta-sidebar-toggle"
                            class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex"
                            aria-expanded="true"
                            aria-label="Perkecil bilah samping"
                            style="min-width: 40px; padding: 0.35rem 0.6rem;"
                        >
                            <i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i>
                        </button>

                        <div class="text-truncate d-none d-sm-block ms-1">
                            <span class="small fw-semibold text-secondary-readable"><?= esc($pageHeading) ?></span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= esc(base_url('/'), 'attr') ?>" class="btn btn-outline-secondary btn-sm d-none d-md-inline-flex">
                            <i class="bi bi-globe2" aria-hidden="true"></i> Portal Publik
                        </a>

                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= esc(base_url('uploads/foto/' . $userFoto), 'attr') ?>" alt="" width="24" height="24" class="rounded-circle object-fit-cover">
                                <span class="d-none d-sm-inline"><?= esc($userName) ?></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 248px;">
                                <p class="fw-bold mb-0"><?= esc($userName) ?></p>
                                <?php if ($userJob !== '') : ?>
                                    <p class="small text-secondary-readable mb-2"><?= esc($userJob) ?></p>
                                <?php endif; ?>
                                <span class="badge <?= $role === 'admin' ? 'badge-sipeta-ok' : 'badge-sipeta-info' ?> mb-3">
                                    Peran: <?= $role === 'admin' ? 'Administrator' : 'Monitoring' ?>
                                </span>
                                <div class="d-grid gap-2">
                                    <a href="<?= esc(base_url('/'), 'attr') ?>" class="btn btn-outline-secondary btn-sm d-md-none">
                                        <i class="bi bi-globe2" aria-hidden="true"></i> Portal Publik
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
                    </div>
                </header>

                <main id="main-content" class="sipeta-admin-content">
                    <div class="container-fluid px-0" style="max-width: 1360px;">
                        <div id="sipeta-live-alerts" aria-live="polite">
                            <?php if ($msg = session()->getFlashdata('success')) : ?>
                                <div class="alert alert-sipeta-success alert-dismissible fade show sipeta-panel-enter" role="status">
                                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc((string) $msg) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($err = session()->getFlashdata('error')) : ?>
                                <div class="alert alert-sipeta-danger alert-dismissible fade show sipeta-panel-enter" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc((string) $err) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                                </div>
                            <?php endif; ?>

                            <?php $errors = session()->getFlashdata('errors'); ?>
                            <?php if (is_array($errors) && $errors !== []) : ?>
                                <div class="alert alert-sipeta-danger alert-dismissible fade show sipeta-panel-enter" role="alert">
                                    <p class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2" aria-hidden="true"></i>Terdapat kesalahan pada isian formulir:</p>
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($errors as $fieldErr) : ?>
                                            <li><?= esc((string) $fieldErr) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?= $this->renderSection('content') ?>
                    </div>
                </main>

                <footer class="sipeta-footer py-3 px-4 mt-auto">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span>&copy; <?= esc(date('Y')) ?> Pengadilan Agama Gorontalo. SIPETA Panel Administrasi.</span>
                        <div class="d-flex gap-3">
                            <a class="link-secondary text-decoration-none" href="<?= esc(base_url('/'), 'attr') ?>">Portal Publik</a>
                            <a class="link-secondary text-decoration-none" href="<?= esc(base_url('api/docs'), 'attr') ?>">Dokumentasi API v1</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

    <?php else : ?>
        <!-- Public Portal & API Docs Shell -->
        <header class="sipeta-navbar sticky-top">
            <?= $this->include('layout/v_nav') ?>
        </header>

        <main id="main-content" class="py-4">
            <div class="container">
                <div id="sipeta-live-alerts" aria-live="polite">
                    <?php if ($msg = session()->getFlashdata('success')) : ?>
                        <div class="alert alert-sipeta-success alert-dismissible fade show sipeta-panel-enter" role="status">
                            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc((string) $msg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($err = session()->getFlashdata('error')) : ?>
                        <div class="alert alert-sipeta-danger alert-dismissible fade show sipeta-panel-enter" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc((string) $err) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                        </div>
                    <?php endif; ?>

                    <?php $errors = session()->getFlashdata('errors'); ?>
                    <?php if (is_array($errors) && $errors !== []) : ?>
                        <div class="alert alert-sipeta-danger alert-dismissible fade show sipeta-panel-enter" role="alert">
                            <p class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2" aria-hidden="true"></i>Terdapat kesalahan pada isian formulir:</p>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $fieldErr) : ?>
                                    <li><?= esc((string) $fieldErr) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
                        </div>
                    <?php endif; ?>
                </div>

                <?= $this->renderSection('content') ?>
            </div>
        </main>

        <footer class="sipeta-footer py-4 mt-auto">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="" width="24" height="29">
                    <span>&copy; <?= esc(date('Y')) ?> Pengadilan Agama Gorontalo. Sistem Informasi Pelaporan Transparansi (SIPETA).</span>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a class="link-secondary text-decoration-none fw-medium" href="<?= esc(base_url('/'), 'attr') ?>">Portal Publik</a>
                    <a class="link-secondary text-decoration-none fw-medium" href="<?= esc(base_url('api/docs'), 'attr') ?>">Dokumentasi API v1</a>
                    <a class="link-secondary text-decoration-none fw-medium" href="<?= esc(base_url($isLogged ? 'monitoring' : 'auth'), 'attr') ?>">
                        <?= $isLogged ? 'Panel Administrasi' : 'Masuk Petugas' ?>
                    </a>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <!-- Reusable Accessible Confirmation Modal -->
    <div class="modal fade" id="sipeta-confirm-modal" tabindex="-1" aria-labelledby="sipeta-confirm-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="sipeta-confirm-form" method="post" action="#">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h2 class="modal-title fs-5 fw-bold" id="sipeta-confirm-title">Konfirmasi Penghapusan</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0" id="sipeta-confirm-message">Apakah Anda yakin ingin menghapus data ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" id="sipeta-confirm-submit">Ya, Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <script src="<?= esc(base_url('assets/js/sipeta-motion.js'), 'attr') ?>" defer></script>
    <script src="<?= esc(base_url('assets/js/sipeta-crud.js'), 'attr') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
