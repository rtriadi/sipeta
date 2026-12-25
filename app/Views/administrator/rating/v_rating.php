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
                        <th>IP</th>
                        <th>Nama</th>
                        <th>Rating</th>
                        <th>Keterangan</th>
                        <th width="15%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($rating as $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['ip'] ?></td>
                            <td><?= $data['nama'] ?></td>
                            <td><?= $data['rating'] ?></td>
                            <td><?= $data['keterangan'] ?></td>
                            <td align="center">
                                <button type="button" class="btn btn-sm btn-warning waves-effect" data-toggle="modal" data-target="#edit<?= $data['id'] ?>"><i class="fa fa-pencil"></i> Edit</button>
                                <a href="<?= site_url('/rating/delete/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <div class="modal fade" id="edit<?= $data['id'] ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <form action="<?= site_url('/rating/update') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <h4 class="sub-title">Form Edit <?= $parent ?></h4>
                                            <div class="form-group row <?= ($validation->hasError('ip') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">IP</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="hidden" class="form-control" name="id" value="<?= $data['id']  ?>">
                                                    <input type="text" class="form-control <?= ($validation->hasError('ip') ? 'form-control-danger' : null) ?>" placeholder="ip" name="ip" value="<?= (old('ip')) ? old('ip') : $data['ip']  ?>">
                                                    <div class="col-form-label"><?= $validation->getError('ip') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row <?= ($validation->hasError('nama') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Nama</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" class="form-control <?= ($validation->hasError('nama') ? 'form-control-danger' : null) ?>" placeholder="nama" name="nama" value="<?= (old('nama')) ? old('nama') : $data['nama']  ?>" readonly>
                                                    <div class="col-form-label"><?= $validation->getError('nama') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row <?= ($validation->hasError('rating') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Rating</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" class="form-control <?= ($validation->hasError('rating') ? 'form-control-danger' : null) ?>" placeholder="rating" name="rating" value="<?= (old('rating')) ? old('rating') : $data['rating']  ?>" readonly>
                                                    <div class="col-form-label"><?= $validation->getError('rating') ?></div>
                                                </div>
                                            </div>
                                            <div class="form-group row <?= ($validation->hasError('keterangan') ? 'has-danger' : null) ?>">
                                                <div class="col-sm-12">
                                                    <label class="col-form-label">Keterangan</label>
                                                </div>
                                                <div class="col-sm-12">
                                                    <input type="text" class="form-control <?= ($validation->hasError('keterangan') ? 'form-control-danger' : null) ?>" placeholder="keterangan" name="keterangan" value="<?= (old('keterangan')) ? old('keterangan') : $data['keterangan']  ?>" readonly>
                                                    <div class="col-form-label"><?= $validation->getError('keterangan') ?></div>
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