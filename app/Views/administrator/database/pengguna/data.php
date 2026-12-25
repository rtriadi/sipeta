<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item text-secondary-readable"><?= esc($parent) ?></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($child) ?></li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0">Manajemen Pengguna</h1>
    </div>
    <a href="<?= esc(base_url('pengguna/create'), 'attr') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus" aria-hidden="true"></i> Tambah Pengguna
    </a>
</div>

<div class="sipeta-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-sipeta table-hover">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Pengguna</th>
                    <th scope="col">NIP</th>
                    <th scope="col">Jabatan &amp; Pangkat</th>
                    <th scope="col">Peran</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengguna)) : ?>
                    <tr><td colspan="7" class="text-center py-4 text-secondary-readable">Belum ada data pengguna.</td></tr>
                <?php else : ?>
                    <?php foreach ($pengguna as $idx => $u) :
                        $foto = basename((string) ($u['foto'] ?: 'default.png'));
                        $role = sipeta_resolve_role((int) $u['id_jabatan'], (int) ($u['jabatan_level'] ?? 0));
                    ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= esc(base_url('uploads/foto/' . $foto), 'attr') ?>" alt="Foto <?= esc($u['nama'], 'attr') ?>" width="36" height="36" class="rounded-circle object-fit-cover" loading="lazy">
                                    <div>
                                        <div class="fw-semibold"><?= esc($u['nama']) ?></div>
                                        <div class="small text-secondary-readable">@<?= esc($u['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= esc($u['nip']) ?></td>
                            <td>
                                <div><?= esc((string) ($u['nama_jabatan'] ?: '-')) ?></div>
                                <div class="small text-secondary-readable"><?= esc((string) ($u['nama_pangkat'] ?: '-')) ?></div>
                            </td>
                            <td>
                                <span class="badge <?= $role === 'admin' ? 'badge-sipeta-ok' : 'badge-sipeta-info' ?>">
                                    <?= $role === 'admin' ? 'Administrator' : 'Monitoring' ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((string) $u['status'] === '1') : ?>
                                    <span class="badge badge-sipeta-ok">Aktif</span>
                                <?php else : ?>
                                    <span class="badge badge-sipeta-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= esc(base_url('pengguna/edit/' . $u['id']), 'attr') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Ubah
                                </a>
                                <?php if ((int) $u['id'] !== (int) session()->get('user_id')) : ?>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger"
                                        data-confirm-action="<?= esc(base_url('pengguna/destroy/' . $u['id']), 'attr') ?>"
                                        data-confirm-message="Hapus akun pengguna <?= esc($u['nama'], 'attr') ?> (@<?= esc($u['username'], 'attr') ?>)?"
                                    >
                                        <i class="bi bi-trash" aria-hidden="true"></i> Hapus
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
