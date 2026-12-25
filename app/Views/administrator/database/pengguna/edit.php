<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>
<?php $foto = basename((string) ($pengguna['foto'] ?: 'default.png')); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="<?= esc(base_url('pengguna'), 'attr') ?>">Pengguna</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ubah Pengguna</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-0">Ubah Pengguna: <?= esc($pengguna['nama']) ?></h1>
    </div>
    <a href="<?= esc(base_url('pengguna'), 'attr') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
    </a>
</div>

<div class="sipeta-card p-4">
    <form method="post" action="<?= esc(base_url('pengguna/update'), 'attr') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= esc((string) $pengguna['id'], 'attr') ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="u-nip" class="form-label">NIP</label>
                <input type="text" id="u-nip" name="nip" class="form-control" value="<?= esc((string) old('nip', $pengguna['nip']), 'attr') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="u-nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="u-nama" name="nama" class="form-control" value="<?= esc((string) old('nama', $pengguna['nama']), 'attr') ?>" required>
            </div>
            <div class="col-md-6">
                <label for="u-jabatan" class="form-label">Jabatan</label>
                <select id="u-jabatan" name="id_jabatan" class="form-select" required>
                    <?php foreach ($jabatan as $j) : ?>
                        <option value="<?= esc((string) $j['id'], 'attr') ?>" <?= (string) old('id_jabatan', $pengguna['id_jabatan']) === (string) $j['id'] ? 'selected' : '' ?>>
                            <?= esc($j['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="u-pangkat" class="form-label">Pangkat / Golongan</label>
                <select id="u-pangkat" name="id_pangkat_gol" class="form-select" required>
                    <?php foreach ($pangkatgol as $p) : ?>
                        <option value="<?= esc((string) $p['id'], 'attr') ?>" <?= (string) old('id_pangkat_gol', $pengguna['id_pangkat_gol']) === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="u-username" class="form-label">Username</label>
                <input type="text" id="u-username" name="username" class="form-control" value="<?= esc((string) old('username', $pengguna['username']), 'attr') ?>" minlength="3" required>
            </div>
            <div class="col-md-6">
                <label for="u-password" class="form-label">Password Baru (Opsional)</label>
                <input type="password" id="u-password" name="password" class="form-control" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengganti password">
                <div class="form-text">Kosongkan bila tidak ingin mengubah password. Jika diisi, minimal 8 karakter.</div>
            </div>
            <div class="col-md-6">
                <label for="u-status" class="form-label">Status Akun</label>
                <select id="u-status" name="status" class="form-select" required>
                    <option value="1" <?= (string) old('status', $pengguna['status']) === '1' ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= (string) old('status', $pengguna['status']) === '0' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="u-ket" class="form-label">Keterangan (Opsional)</label>
                <input type="text" id="u-ket" name="keterangan" class="form-control" value="<?= esc((string) old('keterangan', $pengguna['keterangan'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-md-6">
                <label for="u-foto" class="form-label">Ganti Foto Profil (Opsional)</label>
                <input type="file" id="u-foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview-img="u-foto-preview">
                <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto. Maksimal 2 MB.</div>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <img id="u-foto-preview" src="<?= esc(base_url('uploads/foto/' . $foto), 'attr') ?>" alt="Foto <?= esc($pengguna['nama'], 'attr') ?>" width="72" height="72" class="rounded-circle object-fit-cover border">
            </div>
        </div>
        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
            <a href="<?= esc(base_url('pengguna'), 'attr') ?>" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
