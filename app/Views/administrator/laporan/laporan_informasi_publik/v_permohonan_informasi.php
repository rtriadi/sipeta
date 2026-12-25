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
    <div class="callout <?= $callout ?>">
        <h4>Informasi</h4>
        <p>
            <?= $description ?>
        </p>
    </div>
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data <?= $child ?></h3>
            <button type="button" class="btn btn-sm btn-success pull-right" onclick="tambah()"><i class="fa fa-plus"></i> Tambah</button>
        </div>
        <div class="box-body table-responsive">
            <table id="data-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No.</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Prosedur Permohonan</th>
                        <th>Jenis Informasi</th>
                        <th><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="modal_form">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body form">
                    <form id="form-permohonan-informasi">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group col-md-6">
                                    <?= csrf_field() ?>
                                    <input id="id" type="hidden" name="id" class="form-control">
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
                                <div class="form-group col-md-6">
                                    <label class="control-label">Tahun</label>
                                    <input id="tahun" type="number" name="tahun" class="form-control" min="2020" value="<?= date('Y') ?>">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Prosedur Permohonan</label>
                                    <select id="prosedur_permohonan" name="prosedur_permohonan" class="form-control">
                                        <option value="Biasa">Biasa</option>
                                        <option value="Khusus">Khusus</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Jenis Informasi</label>
                                    <select id="jenis_informasi" name="jenis_informasi" class="form-control">
                                        <option value="Perkara">Perkara</option>
                                        <option value="Non-Perkara">Non-Perkara</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Jumlah Permohonan</label>
                                    <input id="jumlah_permohonan" type="number" name="jumlah_permohonan" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Waktu Rata-rata Pelayanan</label>
                                    <input id="waktu_rata2_pelayanan" type="number" name="waktu_rata2_pelayanan" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="control-label">Jumlah Permohonan yang Dikabulkan</label>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Sepenuhnya</label>
                                    <input id="sepenuhnya" type="number" name="sepenuhnya" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Sebagian</label>
                                    <input id="sebagian" type="number" name="sebagian" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Jumlah Permohonan yang Ditolak</label>
                                    <input id="jumlah_permohonan_ditolak" type="number" name="jumlah_permohonan_ditolak" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="control-label">Alasan Permohonan yang Ditolak</label>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Rahasia</label>
                                    <input id="rahasia" type="number" name="rahasia" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Belum Dikuasai/Selesai</label>
                                    <input id="belum_selesai" type="number" name="belum_selesai" class="form-control" min="0" value="0">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label">Lainnya</label>
                                    <input id="lainnya" type="number" name="lainnya" class="form-control" min="0" value="0">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" onclick="proses()">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal_detail">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th rowspan="2">Prosedur Permohonan</th>
                                <th rowspan="2">Jenis Informasi</th>
                                <th rowspan="2">Jumlah Permohonan</th>
                                <th rowspan="2">Waktu Rata-rata Pelayanan</th>
                                <th colspan="2">Jumlah Permohonan yang Dikabulkan</th>
                                <th rowspan="2">Jumlah permohonan yang Ditolak</th>
                                <th colspan="3">Alasan Permohonan yang Ditolak</th>
                            </tr>
                            <tr>
                                <th>Sepenuhnya</th>
                                <th>Sebagian</th>
                                <th>Rahasia</th>
                                <th>Belum Dikuasai / Selesai</th>
                                <th>Lainnya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="prosedur_permohonan"></span></td>
                                <td><span class="jenis_informasi"></span></td>
                                <td><span class="jumlah_permohonan"></span></td>
                                <td><span class="waktu_rata2_pelayanan"></span></td>
                                <td><span class="sepenuhnya"></span></td>
                                <td><span class="sebagian"></span></td>
                                <td><span class="jumlah_permohonan_ditolak"></span></td>
                                <td><span class="rahasia"></span></td>
                                <td><span class="belum_selesai"></span></td>
                                <td><span class="lainnya"></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>