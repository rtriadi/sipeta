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
                            <form action="<?= site_url('/rkakl/tambah') ?>" method="post">
                                <h4 class="sub-title">Form Tambah <?= $child ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label class="col-form-label">Dipa</label>
                                    <input type="hidden" name="id_rkakl" class="form-control" value="<?= $id_rkakl ?>">
                                    <select name="dipa" class="form-control">
                                        <option value="01">DIPA 01</option>
                                        <option value="04">DIPA 04</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">Laporan <small style="font-style: italic; color: red;">(di isi link google drive)</small></label>
                                    <input type="text" name="laporan" class="form-control">
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-sm btn-block btn-success"><i class="fa fa-save"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body table-responsive">
            <?php if (session()->getFlashdata('errors')) : ?>
                <div class="alert alert-danger" role="alert">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif ?>
            <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>DIPA</th>
                        <th>Laporan</th>
                        <th width="15%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($row as $key => $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['dipa'] ?></td>
                            <td><a href="<?= $data['laporan'] ?>" target="_BLANK"><?= $data['laporan'] ?></a></td>
                            <td align="center">
                                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#ubah<?= $data['id'] ?>"><i class="fa fa-pencil"></i> Ubah</button>
                                <a href="<?= site_url('/rkakl/hapus/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php foreach ($row as $key => $value) : ?>
        <div class="modal fade" id="ubah<?= $value['id'] ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <form action="<?= site_url('/rkakl/ubah') ?>" method="post">
                            <h4 class="sub-title">Form Ubah <?= $child ?></h4>
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="col-form-label">DIPA</label>
                                <input type="hidden" name="id" class="form-control" value="<?= $value['id'] ?>">
                                <input type="hidden" name="id_rkakl" class="form-control" value="<?= $value['id_rkakl'] ?>">
                                <select name="dipa" class="form-control">
                                    <option value="01" <?= $value['dipa'] == '01' ? 'selected' : null ?>>DIPA 01</option>
                                    <option value="04" <?= $value['dipa'] == '04' ? 'selected' : null ?>>DIPA 04</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Laporan <small style="font-style: italic; color: red;">(di isi link google drive)</small></label>
                                <input type="text" name="laporan" class="form-control" value="<?= $value['laporan'] ?>">
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-sm btn-block btn-success"><i class="fa fa-save"></i> Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</section>
<?= $this->endSection() ?>