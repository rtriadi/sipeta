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
                        <th>Jumlah Pengaduan</th>
                        <th>Jumlah Tindak Lanjut</th>
                        <th>Hakim</th>
                        <th>Non-Hakim</th>
                        <th>Ket</th>
                        <th><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="modal_form">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body form">
                    <form id="form-pengaduan">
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
                            <label class="control-label">Jumlah Pengaduan</label>
                            <input id="jumlah_pengaduan" type="number" name="jumlah_pengaduan" class="form-control" min="0" value="0">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="control-label">Jumlah Tindak Lanjut</label>
                            <input id="jumlah_tindak_lanjut" type="number" name="jumlah_tindak_lanjut" class="form-control" min="0" value="0">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">Jumlah Hukum Disiplin</label>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="control-label">Hakim</label>
                            <input id="hakim" type="number" name="hakim" class="form-control" min="0" value="0">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="control-label">Non-Hakim</label>
                            <input id="non_hakim" type="number" name="non_hakim" class="form-control" min="0" value="0">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">Keterangan</label>
                            <input id="ket" type="text" name="ket" class="form-control">
                            <span class="help-block ket"></span>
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
</section>
<?= $this->endSection() ?>