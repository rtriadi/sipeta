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
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data <?= $child ?></h3>
            <button type="button" class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#tambah"><i class="fa fa-plus"></i> Tambah</button>
            <div class="modal fade" id="tambah" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form action="<?= site_url('/jabatan/save') ?>" method="post">
                                <h4 class="sub-title">Form Tambah <?= $parent ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group row <?= ($validation->hasError('nama') ? 'has-danger' : null) ?>">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Nama</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control <?= ($validation->hasError('nama') ? 'form-control-danger' : null) ?>" placeholder="nama" name="nama" value="<?= old('nama') ?>">
                                        <div class="col-form-label"><?= $validation->getError('nama') ?></div>
                                    </div>
                                </div>
                                <div class="form-group row <?= ($validation->hasError('level') ? 'has-danger' : null) ?>">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Level</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <select class="form-control <?= ($validation->hasError('level') ? 'form-control-danger' : null) ?>" name="level">
                                            <option value="">[-Pilih Level-]</option>
                                            <option value="0" <?= old('level') == '0' ? 'selected' : null ?>>Level 0</option>
                                            <option value="1" <?= old('level') == '1' ? 'selected' : null ?>>Level 1</option>
                                            <option value="2" <?= old('level') == '2' ? 'selected' : null ?>>Level 2</option>
                                            <option value="3" <?= old('level') == '3' ? 'selected' : null ?>>Level 3</option>
                                            <option value="4" <?= old('level') == '4' ? 'selected' : null ?>>Level 4</option>
                                            <option value="5" <?= old('level') == '5' ? 'selected' : null ?>>Level 5</option>
                                        </select>
                                        <div class="col-form-label"><?= $validation->getError('level') ?></div>
                                    </div>
                                </div>
                                <div class="form-group row <?= ($validation->hasError('kode') ? 'has-danger' : null) ?>">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Kode</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <select class="form-control <?= ($validation->hasError('kode') ? 'form-control-danger' : null) ?>" name="kode">
                                            <option value="">[-Pilih Kode-]</option>
                                            <?php foreach ($jabatan as $key) : ?>
                                                <option value="<?= $key['nama'] ?>" <?= old('kode') == $key['nama'] ? 'selected' : null ?>><?= $key['nama'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                        <div class="col-form-label"><?= $validation->getError('kode') ?></div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-sm btn-block btn-success"><i class="feather icon-save"></i> Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body table-responsive">
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success background-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled text-white"></i>
                    </button>
                    <strong>(SUCCESS)</strong> <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif ?>
            <?php if ($validation->getErrors()) : ?>
                <div class="alert alert-danger background-danger">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled text-white"></i>
                    </button>
                    <strong>(FAILED)</strong><br>
                    <?php foreach ($validation->getErrors() as $error) : ?>
                        <?= $error . '<br>' ?>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
            <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Level</th>
                        <th>Kode</th>
                        <th width="15%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($jabatan as $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['nama'] ?></td>
                            <td><?= 'Level ' . $data['level'] ?></td>
                            <td><?= $data['kode'] ?></td>
                            <td align="center">
                                <button type="button" class="btn btn-sm btn-warning waves-effect" data-toggle="modal" data-target="#edit<?= $data['id'] ?>"><i class="fa fa-pencil"></i> Edit</button>
                                <a href="<?= site_url('/jabatan/delete/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <div class="modal fade" id="edit<?= $data['id'] ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <form action="<?= site_url('/jabatan/update') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <h4 class="sub-title">Form Edit <?= $parent ?></h4>
                                            <div class="form-group row <?= ($validation->hasError('nama') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Nama</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="hidden" class="form-control" name="id" value="<?= $data['id']  ?>">
                                                    <input type="text" class="form-control <?= ($validation->hasError('nama') ? 'form-control-danger' : null) ?>" placeholder="nama" name="nama" value="<?= (old('nama')) ? old('nama') : $data['nama']  ?>">
                                                    <div class="col-form-label"><?= $validation->getError('nama') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row <?= ($validation->hasError('level') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Level</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <select class="form-control <?= ($validation->hasError('level') ? 'form-control-danger' : null) ?>" name="level">
                                                        <option value="">[-Pilih Level-]</option>
                                                        <option value="0" <?= $data['level'] == '0' ? 'selected' : null ?>>Level 0</option>
                                                        <option value="1" <?= $data['level'] == '1' ? 'selected' : null ?>>Level 1</option>
                                                        <option value="2" <?= $data['level'] == '2' ? 'selected' : null ?>>Level 2</option>
                                                        <option value="3" <?= $data['level'] == '3' ? 'selected' : null ?>>Level 3</option>
                                                        <option value="4" <?= $data['level'] == '4' ? 'selected' : null ?>>Level 4</option>
                                                        <option value="5" <?= $data['level'] == '5' ? 'selected' : null ?>>Level 5</option>
                                                    </select>
                                                    <div class="col-form-label"><?= $validation->getError('level') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row <?= ($validation->hasError('kode') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Kode</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <select class="form-control <?= ($validation->hasError('kode') ? 'form-control-danger' : null) ?>" name="kode">
                                                        <option value="">[-Pilih Kode-]</option>
                                                        <?php foreach ($jabatan as $key) : ?>
                                                            <option value="<?= $key['nama'] ?>" <?= $data['kode'] == $key['nama'] ? 'selected' : null ?>><?= $key['nama'] ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                    <div class="col-form-label"><?= $validation->getError('kode') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <button type="submit" class="btn btn-sm btn-block btn-success"><i class="feather icon-save"></i> Simpan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>