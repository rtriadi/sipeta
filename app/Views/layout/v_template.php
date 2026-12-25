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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= esc(base_url('assets/css/sipeta.css'), 'attr') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="sipeta-navbar sticky-top">
        <?= $this->include('layout/v_nav') ?>
    </header>

    <main id="main-content" class="py-4">
        <div class="container">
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

    <!-- Reusable Accessible Delete Confirmation Modal -->
    <div class="modal fade" id="sipeta-confirm-modal" tabindex="-1" aria-labelledby="sipeta-confirm-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="sipeta-confirm-form" method="post" action="#">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="sipeta-confirm-title">Konfirmasi Penghapusan</h2>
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

    <footer class="sipeta-footer py-3 mt-auto">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?= esc(date('Y')) ?> Pengadilan Agama Gorontalo. Sistem Informasi Pelaporan Transparansi (SIPETA).</span>
            <div class="d-flex gap-3">
                <a class="link-secondary text-decoration-none" href="<?= esc(base_url('/'), 'attr') ?>">Portal Publik</a>
                <a class="link-secondary text-decoration-none" href="<?= esc(base_url('api/docs'), 'attr') ?>">Dokumentasi API v1</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <script src="<?= esc(base_url('assets/js/sipeta-crud.js'), 'attr') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
