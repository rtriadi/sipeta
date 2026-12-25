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
                            <form action="<?= site_url('/neraca/tambah') ?>" method="post">
                                <h4 class="sub-title">Form Tambah <?= $child ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label class="col-form-label">Dipa</label>
                                    <input type="hidden" name="id_neraca" class="form-control" value="<?= $id_neraca ?>">
                                    <select name="dipa" class="form-control">
                                        <option value="01">DIPA 01</option>
                                        <option value="04">DIPA 04</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Bulan</label>
                                    <select id="bulan" name="bulan" class="form-control">
                                        <option value="Januari">Januari</option>
                                        <option value="Februari">Februari</option>
                                        <option value="Maret">Maret</option>
                                        <option value="April">April</option>
                                        <option value="Mei">Mei</option>
                                        <option value="Juni">Juni</option>
                                        <option value="Juli">Juli</option>
                                        <option value="Agustus">Agustus</option>
                                        <option value="September">September</option>
                                        <option value="Oktober">Oktober</option>
                                        <option value="November">November</option>
                                        <option value="Desember">Desember</option>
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
                        <th>Bulan</th>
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
                            <td><?= $data['bulan'] ?></td>
                            <td><a href="<?= $data['laporan'] ?>" target="_BLANK"><?= $data['laporan'] ?></a></td>
                            <td align="center">
                                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#ubah<?= $data['id'] ?>"><i class="fa fa-pencil"></i> Ubah</button>
                                <a href="<?= site_url('/neraca/hapus/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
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
                        <form action="<?= site_url('/neraca/ubah') ?>" method="post">
                            <h4 class="sub-title">Form Ubah <?= $child ?></h4>
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="col-form-label">DIPA</label>
                                <input type="hidden" name="id" class="form-control" value="<?= $value['id'] ?>">
                                <input type="hidden" name="id_neraca" class="form-control" value="<?= $value['id_neraca'] ?>">
                                <select name="dipa" class="form-control">
                                    <option value="01" <?= $value['dipa'] == '01' ? 'selected' : null ?>>DIPA 01</option>
                                    <option value="04" <?= $value['dipa'] == '04' ? 'selected' : null ?>>DIPA 04</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Bulan</label>
                                <select id="bulan" name="bulan" class="form-control">
                                    <option value="Januari" <?= $value['bulan'] == 'Januari' ? 'selected' : null ?>>Januari</option>
                                    <option value="Februari" <?= $value['bulan'] == 'Februari' ? 'selected' : null ?>>Februari</option>
                                    <option value="Maret" <?= $value['bulan'] == 'Maret' ? 'selected' : null ?>>Maret</option>
                                    <option value="April" <?= $value['bulan'] == 'April' ? 'selected' : null ?>>April</option>
                                    <option value="Mei" <?= $value['bulan'] == 'Mei' ? 'selected' : null ?>>Mei</option>
                                    <option value="Juni" <?= $value['bulan'] == 'Juni' ? 'selected' : null ?>>Juni</option>
                                    <option value="Juli" <?= $value['bulan'] == 'Juli' ? 'selected' : null ?>>Juli</option>
                                    <option value="Agustus" <?= $value['bulan'] == 'Agustus' ? 'selected' : null ?>>Agustus</option>
                                    <option value="September" <?= $value['bulan'] == 'September' ? 'selected' : null ?>>September</option>
                                    <option value="Oktober" <?= $value['bulan'] == 'Oktober' ? 'selected' : null ?>>Oktober</option>
                                    <option value="November" <?= $value['bulan'] == 'November' ? 'selected' : null ?>>November</option>
                                    <option value="Desember" <?= $value['bulan'] == 'Desember' ? 'selected' : null ?>>Desember</option>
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