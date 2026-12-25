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
                            <form action="<?= site_url('/keuanganperkara/importExcel') ?>" method="post" enctype="multipart/form-data">
                                <h4 class="sub-title">Form Upload <?= $child ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">File Excel</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input type="file" class="form-control" name="fileexcel" required>
                                        <a href="<?= site_url('/uploads/format_excel/format_keuangan_perkara.xlsx') ?>" class="pull-right"><b>download contoh format excel</b></a>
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
                        <th>Bulan/Tahun</th>
                        <th>Saldo Awal</th>
                        <th>Penerimaan</th>
                        <th>Saldo Akhir</th>
                        <th><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($keuangan_perkara as $key => $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['bulan'] . '/' . $data['tahun'] ?></td>
                            <td><?= $data['saldo_awal'] ?></td>
                            <td><?= $data['penerimaan'] ?></td>
                            <td><?= $data['saldo_akhir'] ?></td>
                            <td width="10%" align="center">
                                <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#detail-keuangan-perkara<?= $data['id'] ?>"><i class="fa fa-eye"></i> Detail</button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php foreach ($keuangan_perkara as $key => $data) : ?>
    <div class="modal fade" id="detail-keuangan-perkara<?= $data['id'] ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <th class="text-center">Uraian</th>
                            <th colspan="2" class="text-center">Jumlah</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Saldo Awal</td>
                                <td class="text-right"><?= $data['saldo_awal'] ?></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Penerimaan</td>
                                <td class="text-right"><?= $data['penerimaan'] ?></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Biaya Proses/ATK/Pemberkasan*)</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_proses_atk_pemberkasan'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Panggilan</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_panggilan'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Penerjemah</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_penerjemah'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Pemberitahuan</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_pemberitahuan'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Sita</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_sita'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Pemeriksaan Setempat</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_pemeriksaan_setempat'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Sumpah</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_sumpah'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Saksi Ahli</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_saksi_ahli'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Pengiriman</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_pengiriman'] ?></td>
                            </tr>
                            <tr>
                                <td>Materai</td>
                                <td></td>
                                <td class="text-right"><?= $data['materai'] ?></td>
                            </tr>
                            <tr>
                                <td>PNBP Biaya Pendaftaran</td>
                                <td></td>
                                <td class="text-right"><?= $data['pnbp_biaya_pendaftaran'] ?></td>
                            </tr>
                            <tr>
                                <td>Redaksi</td>
                                <td></td>
                                <td class="text-right"><?= $data['redaksi'] ?></td>
                            </tr>
                            <tr>
                                <td>PNBP Lain-lain</td>
                                <td></td>
                                <td class="text-right"><?= $data['pnbp_lain_lain'] ?></td>
                            </tr>
                            <tr>
                                <td>Pengembalian Sisa Panjar</td>
                                <td></td>
                                <td class="text-right"><?= $data['pengembalian_sisa_panjar'] ?></td>
                            </tr>
                            <tr>
                                <td>Biaya Lain-lain</td>
                                <td></td>
                                <td class="text-right"><?= $data['biaya_lain_lain'] ?></td>
                            </tr>
                            <tr>
                                <td>Saldo Akhir</td>
                                <td class="text-right"><?= $data['saldo_akhir'] ?></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>