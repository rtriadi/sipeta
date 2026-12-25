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
            <button type="button" class="btn btn-sm btn-info pull-right" style="margin-right: 2px" data-toggle="modal" data-target="#detail-realisasi-anggaran"><i class="fa fa-eye"></i> Detail</button>
            <div class="modal fade" id="upload" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form action="<?= site_url('/realisasianggaran/importExcel/' . $id_realisasi_anggaran) ?>" method="post" enctype="multipart/form-data">
                                <h4 class="sub-title">Form Upload <?= $child ?></h4>
                                <?= csrf_field() ?>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">File Excel</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input type="file" class="form-control" name="fileexcel" required>
                                        <a href="<?= site_url('/uploads/format_excel/format_realisasi_anggaran.xlsx') ?>" class="pull-right"><b>download contoh format excel</b></a>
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
                        <th>Uraian Belanja</th>
                        <th>Pagu DIPA</th>
                        <th width="5%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($row as $key => $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['uraian_belanja'] ?></td>
                            <td><?= $data['pagu_dipa'] ?></td>
                            <td align="center">
                                <a href="<?= site_url('/realisasianggaran/delete/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<div class="modal fade" id="detail-realisasi-anggaran" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <td width="15%">Satuan Kerja</td>
                        <td>: <?= $realisasi_anggaran['satuan_kerja'] ?></td>
                    </tr>
                    <tr>
                        <td>K/L</td>
                        <td>: <?= $realisasi_anggaran['k_l'] ?></td>
                    </tr>
                    <tr>
                        <td>Unit Organisasi</td>
                        <td>: <?= $realisasi_anggaran['unit_organisasi'] ?></td>
                    </tr>
                </table>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Uraian Belanja</th>
                            <th rowspan="2">Pagu DIPA</th>
                            <th colspan="2">Realisasi s.d Bulan Lalu</th>
                            <th colspan="2">Realisasi Bulan lni</th>
                            <th colspan="2">Realisasi s.d Bulan lni</th>
                            <th colspan="2">Sisa Dana s.d Bulan lnl</th>
                        </tr>
                        <tr>
                            <th>Rp.</th>
                            <th>%</th>
                            <th>Rp.</th>
                            <th>%</th>
                            <th>Rp.</th>
                            <th>%</th>
                            <th>Rp.</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_pagu_dipa = 0;
                        $total_realisasi_sd_bulan_lalu_rp = 0;
                        $total_realisasi_sd_bulan_lalu_persen = 0;
                        $total_realisasi_bulan_ini_rp = 0;
                        $total_realisasi_bulan_ini_persen = 0;
                        $total_realisasi_sd_bulan_ini_rp = 0;
                        $total_realisasi_sd_bulan_ini_persen = 0;
                        $total_sisa_dana_sd_bulan_ini_rp = 0;
                        $total_sisa_dana_sd_bulan_ini_persen = 0;
                        ?>
                        <?php $counter = 0;
                        $number = 1;
                        foreach ($row as $key => $data) : ?>
                            <?php
                            $counter++;
                            $total_pagu_dipa += str_replace(',', '', $data['pagu_dipa']);
                            $total_realisasi_sd_bulan_lalu_rp += str_replace(',', '', $data['realisasi_sd_bulan_lalu_rp']);
                            $total_realisasi_sd_bulan_lalu_persen += number_format($data['realisasi_sd_bulan_lalu_persen'], 2);
                            $total_realisasi_bulan_ini_rp += str_replace(',', '', $data['realisasi_bulan_ini_rp']);
                            $total_realisasi_bulan_ini_persen += number_format($data['realisasi_bulan_ini_persen'], 2);
                            $total_realisasi_sd_bulan_ini_rp += str_replace(',', '', $data['realisasi_sd_bulan_ini_rp']);
                            $total_realisasi_sd_bulan_ini_persen += number_format($data['realisasi_sd_bulan_ini_persen'], 2);
                            $total_sisa_dana_sd_bulan_ini_rp += str_replace(',', '', $data['sisa_dana_sd_bulan_ini_rp']);
                            $total_sisa_dana_sd_bulan_ini_persen += number_format($data['sisa_dana_sd_bulan_ini_persen'], 2);
                            ?>
                            <tr>
                                <td><?= $number++ ?></td>
                                <td><?= $data['uraian_belanja'] ?></td>
                                <td><?= $data['pagu_dipa'] ?></td>
                                <td><?= $data['realisasi_sd_bulan_lalu_rp'] ?></td>
                                <td><?= $data['realisasi_sd_bulan_lalu_persen'] ?></td>
                                <td><?= $data['realisasi_bulan_ini_rp'] ?></td>
                                <td><?= $data['realisasi_bulan_ini_persen'] ?></td>
                                <td><?= $data['realisasi_sd_bulan_ini_rp'] ?></td>
                                <td><?= $data['realisasi_sd_bulan_ini_persen'] ?></td>
                                <td><?= $data['sisa_dana_sd_bulan_ini_rp'] ?></td>
                                <td><?= $data['sisa_dana_sd_bulan_ini_persen'] ?></td>
                            </tr>
                        <?php endforeach ?>
                        <tr>
                            <th colspan="2">Total</th>
                            <th><?= number_format($total_pagu_dipa, 2) ?></th>
                            <th><?= number_format($total_realisasi_sd_bulan_lalu_rp, 2) ?></th>
                            <th><?= number_format($total_realisasi_sd_bulan_lalu_persen) != 0 ? number_format($total_realisasi_sd_bulan_lalu_persen / $counter, 2) : '0.00' ?></th>
                            <th><?= number_format($total_realisasi_bulan_ini_rp, 2) ?></th>
                            <th><?= number_format($total_realisasi_bulan_ini_persen) != 0 ? number_format($total_realisasi_bulan_ini_persen / $counter, 2) : '0.00' ?></th>
                            <th><?= number_format($total_realisasi_sd_bulan_ini_rp, 2) ?></th>
                            <th><?= number_format($total_realisasi_sd_bulan_ini_persen) != 0 ? number_format($total_realisasi_sd_bulan_ini_persen / $counter, 2) : '0.00' ?></th>
                            <th><?= number_format($total_sisa_dana_sd_bulan_ini_rp, 2) ?></th>
                            <th><?= number_format($total_sisa_dana_sd_bulan_ini_persen) != 0 ? number_format($total_sisa_dana_sd_bulan_ini_persen / $counter, 2) : '0.00' ?></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>