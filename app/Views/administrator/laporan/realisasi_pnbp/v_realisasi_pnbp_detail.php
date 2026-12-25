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
            <button type="button" class="btn btn-sm btn-success pull-right" data-toggle="modal" data-target="#upload"><i class="fa fa-upload"></i> Upload</button>
            <div class="modal fade" id="upload" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form action="<?= site_url('/realisasipnbp/importExcel/' . $id_realisasi_pnbp) ?>" method="post" enctype="multipart/form-data">
                                <h4 class="sub-title">Form Upload <?= $child ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">File Excel</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input type="file" class="form-control" name="fileexcel" required>
                                        <a href="<?= site_url('/uploads/format_excel/format_realisasi_pnbp.xlsx') ?>" class="pull-right"><b>download contoh format excel</b></a>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-sm btn-block btn-success"><i class="fa fa-save"></i> Simpan</button>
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
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php elseif (session()->getFlashdata('errors')) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= session()->getFlashdata('errors')['fileexcel'] ?>
                </div>
            <?php endif ?>
            <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Map</th>
                        <th>Uraian Jenis Penerimaan Negara Bukan Pajak</th>
                        <th>Umum (Rp)</th>
                        <th>Fungsional (Rp)</th>
                        <th>Jumlah (Rp)</th>
                        <th width="5%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($row as $key => $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['map'] ?></td>
                            <td><?= $data['uraian_jenis_pnbp'] ?></td>
                            <td><?= $data['umum'] ?></td>
                            <td><?= $data['fungsional'] ?></td>
                            <td><?= $data['jumlah'] ?></td>
                            <td align="center">
                                <a href="<?= site_url('/realisasipnbp/delete/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>