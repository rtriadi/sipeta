<?= $this->extend('layout/v_template') ?>
<?= $this->section('contents') ?>
<section class="content-header">
    <h1>
        <?= $child ?>
        <small></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?= site_url('/home') ?>"><i class="fa fa-home"></i> Home</a></li>
        <li><a href="#"><?= $parent ?></a></li>
        <li class="active"><?= $child ?></li>
    </ol>
</section>
<section class="content">
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success background-success">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <i class="icofont icofont-close-line-circled text-white"></i>
            </button>
            <strong>Berhasil!</strong> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif ?>
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data <?= $child ?></h3>
            <a href="<?= site_url('/pengguna') ?>" class="btn btn-sm btn-default pull-right"><i class="fa fa-mail-reply"></i> Kembali</a>
        </div>
        <div class="box-body">
            <form action="<?= site_url('/pengguna/update') ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <?= csrf_field() ?>
                        <div class="form-group <?= ($validation->hasError('nip') ? 'has-error' : null) ?>">
                            <label class="col-form-label">NIP</label>
                            <input type="hidden" class="form-control" name="id" value="<?= $pengguna['id'] ?>">
                            <input type="hidden" class="form-control" name="fotoLama" value="<?= $pengguna['foto'] ?>">
                            <input type="text" class="form-control nip <?= ($validation->hasError('nip') ? 'form-control-danger' : null) ?>" placeholder="nip" name="nip" value="<?= (old('nip')) ? old('nip') : $pengguna['nip'] ?>">
                            <div class="help-block"><?= $validation->getError('nip') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('nama') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Nama</label>
                            <input type="text" class="form-control <?= ($validation->hasError('nama') ? 'form-control-danger' : null) ?>" placeholder="nama" name="nama" value="<?= (old('nama')) ? old('nama') : $pengguna['nama'] ?>">
                            <div class="help-block"><?= $validation->getError('nama') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('id_jabatan') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Jabatan</label>
                            <select class="form-control select2 <?= ($validation->hasError('id_jabatan') ? 'form-control-danger' : null) ?>" name="id_jabatan">
                                <option value="">[-Pilih Jabatan-]</option>
                                <?php foreach ($jabatan as $key) : ?>
                                    <option value="<?= $key['id'] ?>" <?= $pengguna['id_jabatan'] == $key['id'] ? 'selected' : null ?>><?= $key['nama'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <div class="help-block"><?= $validation->getError('id_jabatan') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('id_pangkat_gol') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Pangkat/Gol</label>
                            <select class="form-control select2 <?= ($validation->hasError('id_pangkat_gol') ? 'form-control-danger' : null) ?>" name="id_pangkat_gol">
                                <option value="">[-Pilih Pangkat/Gol-]</option>
                                <?php foreach ($pangkatgol as $key) : ?>
                                    <option value="<?= $key['id'] ?>" <?= $pengguna['id_pangkat_gol'] == $key['id'] ? 'selected' : null ?>><?= $key['nama'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <div class="help-block"><?= $validation->getError('id_pangkat_gol') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('foto') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Foto</label>
                            <input id="foto" type="file" class="form-control <?= ($validation->hasError('foto') ? 'form-control-danger' : null) ?>" placeholder="foto" name="foto" onchange="previewImg()" value="<?= old('foto') ?>">
                            <div class="col-form-label">
                                <?= ($validation->hasError('foto') ? $validation->getError('foto') : '<small class="text-danger"><i>* biarkan kosong jika tidak diganti</i></small>') ?>
                            </div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('foto') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Preview Foto</label>
                            <img src="<?= site_url() ?>uploads/foto/<?= $pengguna['foto'] ?>" class="img-thumbnail img-preview" width="150px">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group <?= ($validation->hasError('username') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Username</label>
                            <input type="text" class="form-control username <?= ($validation->hasError('username') ? 'form-control-danger' : null) ?>" placeholder="username" name="username" value="<?= (old('username')) ? old('username') : $pengguna['username'] ?>">
                            <div class="help-block"><?= $validation->getError('username') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('password') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Password</label>
                            <input type="password" class="form-control password <?= ($validation->hasError('password') ? 'form-control-danger' : null) ?>" placeholder="password" name="password">
                            <div class="help-block"><?= $validation->getError('password') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('status') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Status</label>
                            <select class="form-control <?= ($validation->hasError('status') ? 'form-control-danger' : null) ?>" name="status">
                                <option value="">[-Pilih Status-]</option>
                                <option value="1" <?= $pengguna['status'] == '1' ? 'selected' : null ?>>Aktif</option>
                                <option value="0" <?= $pengguna['status'] == '0' ? 'selected' : null ?>>Tidak Aktif</option>
                            </select>
                            <div class="help-block"><?= $validation->getError('status') ?></div>
                        </div>
                        <div class="form-group <?= ($validation->hasError('keterangan') ? 'has-error' : null) ?>">
                            <label class="col-form-label">Keterangan</label>
                            <input type="text" class="form-control <?= ($validation->hasError('keterangan') ? 'form-control-danger' : null) ?>" placeholder="keterangan" name="keterangan" value="<?= (old('keterangan')) ? old('keterangan') : $pengguna['keterangan'] ?>">
                            <div class="help-block"><?= $validation->getError('keterangan') ?></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-sm btn-block btn-success"><i class="fa fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>