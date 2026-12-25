<?= $this->extend('layout/v_template') ?>
<?= $this->section('contents') ?>
<section class="content-header">
    <h1>
        <?= $child ?>
        <small></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?= site_url('home') ?>"><i class="fa fa-home"></i> Home</a></li>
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
                        <th>Semester</th>
                        <th>Tahun</th>
                        <th>Laporan</th>
                        <th width="15%"><i class="fa fa-cogs"></i></th>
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
                    <form id="form-keuangan">
                        <div class="form-group col-md-12">
                            <?= csrf_field() ?>
                            <input id="id" type="hidden" name="id" class="form-control">
                            <label class="control-label">Semester</label>
                            <select id="semester" name="semester" class="form-control">
                                <option value="Semester I">Semester I</option>
                                <option value="Semester II">Semester II</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">Tahun</label>
                            <input id="tahun" type="number" name="tahun" class="form-control" min="2020" value="<?= date('Y') ?>">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">Laporan <small style="font-style: italic; color: red;">(di isi link google drive)</small></label>
                            <input id="laporan" type="text" name="laporan" class="form-control">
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