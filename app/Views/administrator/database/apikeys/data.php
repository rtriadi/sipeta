<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 font-display fw-bold mb-1">Manajemen API Keys Mitra</h1>
        <p class="small text-secondary-readable mb-0">
            Terbitkan dan kendalikan kunci <code>X-API-Key</code> bagi aplikasi mitra untuk kuota rate-limit lebih tinggi serta pemantauan pemakaian.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('api/docs'), 'attr') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-book" aria-hidden="true"></i> Dokumentasi API
        </a>
        <button
            type="button"
            class="btn btn-primary"
            data-edit-modal="apikey-modal"
            data-action="<?= esc(base_url('apikeys/store'), 'attr') ?>"
            data-modal-title="Buat API Key Baru"
            data-record="<?= esc((string) json_encode(['id' => '', 'name' => '', 'rate_limit_per_min' => '300'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
        >
            <i class="bi bi-key" aria-hidden="true"></i> Buat API Key
        </button>
    </div>
</div>

<?php if (is_array($newApiKey) && ! empty($newApiKey['plain_key'])) : ?>
    <section class="sipeta-card p-4 mb-4 sipeta-panel-enter" style="border-color: var(--sipeta-accent-border); background-color: var(--sipeta-accent-soft);" role="status" aria-labelledby="new-key-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <span class="badge badge-sipeta-warn mb-2">Tampil Satu Kali</span>
                <h2 id="new-key-heading" class="h5 font-display fw-bold mb-1" style="color: var(--sipeta-accent-text);">
                    Salin API Key Baru untuk <?= esc((string) ($newApiKey['name'] ?? 'Mitra')) ?> Sekarang
                </h2>
                <p class="small mb-0" style="color: var(--sipeta-accent-text);">
                    Kunci hanya disimpan dalam bentuk hash SHA-256 dan tidak dapat ditampilkan lagi setelah halaman ini ditutup atau dimuat ulang.
                </p>
            </div>
        </div>

        <div class="input-group mb-3">
            <label for="new-api-key-value" class="visually-hidden">Nilai API Key baru</label>
            <input
                type="text"
                id="new-api-key-value"
                class="form-control font-mono-code fw-semibold bg-white"
                value="<?= esc((string) $newApiKey['plain_key'], 'attr') ?>"
                readonly
            >
            <button
                type="button"
                class="btn btn-primary"
                data-copy-target="new-api-key-value"
            >
                <i class="bi bi-clipboard" aria-hidden="true"></i> Salin Kunci
            </button>
        </div>

        <div class="small fw-semibold mb-1" style="color: var(--sipeta-accent-text);">Contoh pengujian dengan cURL:</div>
        <div class="sipeta-code-box d-flex flex-wrap justify-content-between align-items-center gap-2">
            <code id="new-api-key-curl">curl -H "X-API-Key: <?= esc((string) $newApiKey['plain_key']) ?>" "<?= esc(base_url('api/v1/dipa')) ?>"</code>
            <button type="button" class="btn btn-sm btn-outline-light" data-copy-target="new-api-key-curl" style="min-height: 36px;">
                <i class="bi bi-clipboard" aria-hidden="true"></i> Salin cURL
            </button>
        </div>
    </section>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold text-secondary-readable d-block mb-1">Total API Key Terdaftar</span>
            <span class="h2 font-display fw-bold mb-0 tabular-nums"><?= esc((string) $totalKeys) ?></span>
        </div>
    </div>
    <div class="col-6 col-sm-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold d-block mb-1" style="color: var(--sipeta-primary);">Kunci Aktif</span>
            <span class="h2 font-display fw-bold mb-0 tabular-nums" style="color: var(--sipeta-primary);"><?= esc((string) $activeKeys) ?></span>
        </div>
    </div>
    <div class="col-6 col-sm-4" data-reveal>
        <div class="sipeta-card p-3 p-md-4 sipeta-lift">
            <span class="small fw-semibold text-secondary-readable d-block mb-1">Nonaktif</span>
            <span class="h2 font-display fw-bold mb-0 tabular-nums"><?= esc((string) $inactiveKeys) ?></span>
        </div>
    </div>
</div>

<div class="sipeta-card overflow-visible" data-reveal>
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col" style="width: 52px;">No</th>
                    <th scope="col">Nama Aplikasi / Mitra</th>
                    <th scope="col">Prefix Kunci</th>
                    <th scope="col" class="num-col">Kuota / Menit</th>
                    <th scope="col">Status</th>
                    <th scope="col">Terakhir Digunakan</th>
                    <th scope="col" class="text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($keys)) : ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <span class="sipeta-icon-box mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.35rem;" aria-hidden="true">
                                <i class="bi bi-key"></i>
                            </span>
                            <p class="fw-bold mb-1">Belum ada API Key mitra yang dibuat.</p>
                            <p class="small text-secondary-readable mb-3">
                                Klik tombol <strong>Buat API Key</strong> di kanan atas untuk menerbitkan kunci akses mitra dengan kuota 300+ permintaan per menit.
                            </p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($keys as $idx => $row) :
                        $active = (int) ($row['is_active'] ?? 0) === 1;
                    ?>
                        <tr>
                            <td class="tabular-nums text-secondary-readable"><?= $idx + 1 ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($row['name']) ?></div>
                                <div class="small text-secondary-readable">Dibuat <?= esc(tgl_indo($row['created_at'] ?? null)) ?></div>
                            </td>
                            <td><code class="font-mono-code px-2 py-1 rounded" style="background: var(--sipeta-bg-subtle); color: var(--sipeta-primary);"><?= esc($row['key_prefix']) ?>...****</code></td>
                            <td class="num-col fw-semibold"><?= esc(number_format((int) $row['rate_limit_per_min'], 0, ',', '.')) ?> req/mnt</td>
                            <td>
                                <?php if ($active) : ?>
                                    <span class="badge badge-sipeta-ok"><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>Aktif</span>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-danger"><i class="bi bi-pause-circle-fill me-1" aria-hidden="true"></i>Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (! empty($row['last_used_at'])) : ?>
                                    <span class="small tabular-nums"><?= esc((string) $row['last_used_at']) ?></span>
                                <?php else : ?>
                                    <span class="small text-secondary-readable">Belum pernah dipakai</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-edit-modal="apikey-modal"
                                        data-action="<?= esc(base_url('apikeys/update'), 'attr') ?>"
                                        data-modal-title="Ubah Pengaturan API Key"
                                        data-record="<?= esc((string) json_encode(['id' => $row['id'], 'name' => $row['name'], 'rate_limit_per_min' => (string) $row['rate_limit_per_min']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), 'attr') ?>"
                                    >
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                    </button>

                                    <div class="dropdown">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                            data-bs-toggle="dropdown"
                                            data-bs-popper-config='{"strategy":"fixed"}'
                                            aria-expanded="false"
                                            aria-label="Aksi lainnya untuk <?= esc($row['name'], 'attr') ?>"
                                        >
                                            Aksi
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <form method="post" action="<?= esc(base_url('apikeys/toggle/' . $row['id']), 'attr') ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi <?= $active ? 'bi-pause-circle' : 'bi-play-circle' ?>" aria-hidden="true"></i>
                                                        <?= $active ? 'Nonaktifkan Kunci' : 'Aktifkan Kunci' ?>
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <button
                                                    type="button"
                                                    class="dropdown-item"
                                                    data-confirm-action="<?= esc(base_url('apikeys/rotate/' . $row['id']), 'attr') ?>"
                                                    data-confirm-title="Konfirmasi Putar Ulang Kunci"
                                                    data-confirm-label="Ya, Putar Kunci"
                                                    data-confirm-variant="btn-primary"
                                                    data-confirm-message="Putar ulang API Key untuk <?= esc($row['name'], 'attr') ?>? Kunci lama akan segera tidak berlaku dan diganti kunci baru."
                                                >
                                                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Putar Ulang Kunci
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button
                                                    type="button"
                                                    class="dropdown-item text-danger-action"
                                                    data-confirm-action="<?= esc(base_url('apikeys/delete/' . $row['id']), 'attr') ?>"
                                                    data-confirm-title="Konfirmasi Penghapusan"
                                                    data-confirm-label="Ya, Hapus Permanen"
                                                    data-confirm-variant="btn-danger"
                                                    data-confirm-message="Hapus permanen API Key milik <?= esc($row['name'], 'attr') ?>? Aplikasi mitra yang masih memakai kunci ini akan kembali ke kuota publik 60 req/menit."
                                                >
                                                    <i class="bi bi-trash" aria-hidden="true"></i> Hapus Permanen
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="apikey-modal" tabindex="-1" aria-labelledby="apikey-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= esc(base_url('apikeys/store'), 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="">
                <div class="modal-header">
                    <h2 class="modal-title fs-5 fw-bold" id="apikey-modal-title">Buat API Key Baru</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="ak-name" class="form-label">Nama Aplikasi / Mitra</label>
                        <input
                            type="text"
                            id="ak-name"
                            name="name"
                            class="form-control"
                            maxlength="120"
                            placeholder="Contoh: Portal Website PA Gorontalo"
                            required
                        >
                    </div>
                    <div class="mb-0">
                        <label for="ak-quota" class="form-label">Kuota Rate-Limit (Permintaan per Menit)</label>
                        <input
                            type="number"
                            id="ak-quota"
                            name="rate_limit_per_min"
                            class="form-control tabular-nums"
                            min="60"
                            max="10000"
                            value="300"
                            required
                        >
                        <div class="form-text">Kuota default publik adalah 60 req/menit. Masukkan 300 sampai 10.000 untuk aplikasi mitra tepercaya.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
