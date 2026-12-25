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
            <img src="<?= esc(base_url('assets/img/logo.png'), 'attr') ?>" alt="Logo Pengadilan Agama Gorontalo" width="34" height="41">
            <span>
                SIPETA
                <span class="sipeta-brand-sub">PA Gorontalo</span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sipetaMainNav" aria-controls="sipetaMainNav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="sipetaMainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?= $isActive(['', 'home']) ? 'active' : '' ?>" <?= $isActive(['', 'home']) ? 'aria-current="page"' : '' ?> href="<?= esc(base_url('/'), 'attr') ?>">Beranda</a>
                </li>

                <?php if ($isLogged) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['monitoring']) ? 'active' : '' ?>" <?= $isActive(['monitoring']) ? 'aria-current="page"' : '' ?> href="<?= esc(base_url('monitoring'), 'attr') ?>">Monitoring</a>
                    </li>
                <?php endif; ?>

                <?php if ($isLogged && $role === 'admin') : ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $isActive(['dipa', 'rkakl', 'neraca', 'calk', 'realisasianggaran', 'realisasipnbp', 'keuangan']) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Keuangan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= $isActive(['dipa']) ? 'active' : '' ?>" href="<?= esc(base_url('dipa'), 'attr') ?>">DIPA</a></li>
                            <li><a class="dropdown-item <?= $isActive(['rkakl']) ? 'active' : '' ?>" href="<?= esc(base_url('rkakl'), 'attr') ?>">RKA-KL</a></li>
                            <li><a class="dropdown-item <?= $isActive(['neraca']) ? 'active' : '' ?>" href="<?= esc(base_url('neraca'), 'attr') ?>">Neraca Keuangan</a></li>
                            <li><a class="dropdown-item <?= $isActive(['calk']) ? 'active' : '' ?>" href="<?= esc(base_url('calk'), 'attr') ?>">CALK</a></li>
                            <li><a class="dropdown-item <?= $isActive(['realisasianggaran']) ? 'active' : '' ?>" href="<?= esc(base_url('realisasianggaran'), 'attr') ?>">Realisasi Anggaran</a></li>
                            <li><a class="dropdown-item <?= $isActive(['realisasipnbp']) ? 'active' : '' ?>" href="<?= esc(base_url('realisasipnbp'), 'attr') ?>">Realisasi PNBP</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item <?= $isActive(['keuangan']) ? 'active' : '' ?>" href="<?= esc(base_url('keuangan'), 'attr') ?>">Laporan Keuangan</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $isActive(['biayaperkara', 'keuanganperkara', 'informasipublik', 'pengaduan']) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Perkara &amp; Publik
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= $isActive(['biayaperkara']) ? 'active' : '' ?>" href="<?= esc(base_url('biayaperkara'), 'attr') ?>">Biaya Perkara</a></li>
                            <li><a class="dropdown-item <?= $isActive(['keuanganperkara']) ? 'active' : '' ?>" href="<?= esc(base_url('keuanganperkara'), 'attr') ?>">Keuangan Perkara (Rincian)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item <?= $isActive(['informasipublik']) ? 'active' : '' ?>" href="<?= esc(base_url('informasipublik'), 'attr') ?>">Informasi Publik (PPID)</a></li>
                            <li><a class="dropdown-item <?= $isActive(['pengaduan']) ? 'active' : '' ?>" href="<?= esc(base_url('pengaduan'), 'attr') ?>">Pelayanan Pengaduan</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $isActive(['tahunan', 'lkjip', 'asetinventaris', 'lhkpn', 'lhkasn']) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Kinerja &amp; Kepatuhan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= $isActive(['tahunan']) ? 'active' : '' ?>" href="<?= esc(base_url('tahunan'), 'attr') ?>">Laporan Tahunan</a></li>
                            <li><a class="dropdown-item <?= $isActive(['lkjip']) ? 'active' : '' ?>" href="<?= esc(base_url('lkjip'), 'attr') ?>">LKjIP (SAKIP)</a></li>
                            <li><a class="dropdown-item <?= $isActive(['asetinventaris']) ? 'active' : '' ?>" href="<?= esc(base_url('asetinventaris'), 'attr') ?>">Daftar Aset &amp; Inventaris</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item <?= $isActive(['lhkpn']) ? 'active' : '' ?>" href="<?= esc(base_url('lhkpn'), 'attr') ?>">LHKPN</a></li>
                            <li><a class="dropdown-item <?= $isActive(['lhkasn']) ? 'active' : '' ?>" href="<?= esc(base_url('lhkasn'), 'attr') ?>">LHKASN / LHK</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $isActive(['pengguna', 'jabatan', 'pangkatgol', 'rating', 'apikeys']) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Administrasi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?= $isActive(['pengguna']) ? 'active' : '' ?>" href="<?= esc(base_url('pengguna'), 'attr') ?>">Pengguna</a></li>
                            <li><a class="dropdown-item <?= $isActive(['jabatan']) ? 'active' : '' ?>" href="<?= esc(base_url('jabatan'), 'attr') ?>">Jabatan</a></li>
                            <li><a class="dropdown-item <?= $isActive(['pangkatgol']) ? 'active' : '' ?>" href="<?= esc(base_url('pangkatgol'), 'attr') ?>">Pangkat &amp; Golongan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item <?= $isActive(['rating']) ? 'active' : '' ?>" href="<?= esc(base_url('rating'), 'attr') ?>">Penilaian Masyarakat</a></li>
                            <li><a class="dropdown-item <?= $isActive(['apikeys']) ? 'active' : '' ?>" href="<?= esc(base_url('apikeys'), 'attr') ?>">API Keys Mitra</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link <?= $isActive(['listapi', 'api']) ? 'active' : '' ?>" <?= $isActive(['listapi', 'api']) ? 'aria-current="page"' : '' ?> href="<?= esc(base_url('api/docs'), 'attr') ?>">API v1</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($isLogged) : ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= esc(base_url('uploads/foto/' . $userFoto), 'attr') ?>" alt="" width="26" height="26" class="rounded-circle object-fit-cover">
                            <span class="d-none d-sm-inline"><?= esc($userName) ?></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 240px;">
                            <p class="fw-bold mb-0"><?= esc($userName) ?></p>
                            <p class="small text-secondary-readable mb-2"><?= esc((string) (session()->get('jabatan') ?? '')) ?></p>
                            <span class="badge <?= $role === 'admin' ? 'badge-sipeta-ok' : 'badge-sipeta-info' ?> mb-3">
                                Peran: <?= $role === 'admin' ? 'Administrator' : 'Monitoring' ?>
                            </span>
                            <form method="post" action="<?= esc(base_url('auth/logout'), 'attr') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else : ?>
                    <a class="btn btn-primary" href="<?= esc(base_url('auth'), 'attr') ?>">
                        <i class="bi bi-shield-lock" aria-hidden="true"></i> Masuk Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
