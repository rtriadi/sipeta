<?= $this->extend('layout/v_template_pencarian') ?>
<?= $this->section('contents') ?>
<section class="content">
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
    <div class="row">
        <div class="col-md-12">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#listLaporan" data-toggle="tab">Laporan</a></li>
                    <li><a href="#rating" data-toggle="tab">Rating Aplikasi</a></li>
                    <li class="pull-right"><a href="#" class="text-muted"><i class="fa fa-gear"></i></a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="listLaporan">
                        <b>Petunjuk pencarian laporan:</b>
                        <p>Pilih <code>Semester, Bulan dan Tahun</code> di kolom pencarian. Jika muncul pemberitahuan berwarna merah, menandakan bahwa data tersebut belum ada.</p>
                        <form id="formPencarian">
                            <fieldset>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Daftar Laporan</label>
                                            <select id="laporan" name="laporan" class="form-control" disabled>
                                                <option value="">--Pilih Laporan--</option>
                                                <option value="lhkpn">LHKPN</option>
                                                <option value="calk">CALK</option>
                                                <option value="dipa">DIPA</option>
                                                <option value="neraca">NERACA</option>
                                                <option value="rkakl">RKAK-L</option>
                                                <option value="tahunan">Laporan Tahunan</option>
                                                <option value="realisasi_anggaran">Laporan Realisasi Anggaran</option>
                                                <option value="aset_inventaris">Daftar Aset dan Inventaris</option>
                                                <option value="informasi_publik">Laporan Pelayanan Informasi Publik</option>
                                                <option value="lhkasn">LHKASN</option>
                                                <option value="realisasi_pnbp">Realisasi PNBP</option>
                                                <option value="biaya_perkara">Laporan Biaya Perkara</option>
                                                <option value="keuangan">Laporan Keuangan</option>
                                                <option value="lkjip">LKjIP</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="control-label">Semester</label>
                                            <select id="semester" name="semester" class="form-control">
                                                <option value="I">Semester I</option>
                                                <option value="II">Semester II</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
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
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="control-label">Tahun</label>
                                            <input id="tahun" type="number" name="tahun" class="form-control" min="2010" value="<?= date('Y') ?>">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <div id="container" class="table-responsive"></div>
                    </div>
                    <div class="tab-pane" id="rating">
                        <b>Petunjuk pemberian rating:</b>
                        <p>Masukan <code>Nama Lengkap</code> dan Pilih <code>Rating</code> sesuai tingkat kemudahan informasi yang anda dapat dengan Aplikasi. Kemudian tekan tombol <code>Simpan</code></p>
                        <form id="formRating" action="<?= site_url('informasi/submit_rating') ?>" method="POST">
                            <?= csrf_field() ?>
                            <?php
                            function getUserIP()
                            {
                                // Get real visitor IP behind CloudFlare network
                                if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
                                    $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                    $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                }
                                $client  = @$_SERVER['HTTP_CLIENT_IP'];
                                $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
                                $remote  = $_SERVER['REMOTE_ADDR'];

                                if (filter_var($client, FILTER_VALIDATE_IP)) {
                                    $ip = $client;
                                } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
                                    $ip = $forward;
                                } else {
                                    $ip = $remote;
                                }
                                return $ip;
                            }
                            ?>
                            <fieldset>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Nama Lengkap</label>
                                            <input type="hidden" name="kode" id="kode" class="form-control" value="<?= $kode ?>" readonly>
                                            <input type="hidden" name="ip" id="ip" class="form-control" value="<?= getUserIP() ?>" readonly>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= old('nama') ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label">Rating</label>
                                            <select id="rating" name="rating" class="form-control">
                                                <option value="">[Pilih Rating]</option>
                                                <option value="1" <?= old('rating') == '1' ? 'selected' : null ?>>Sangat Sulit</option>
                                                <option value="2" <?= old('rating') == '2' ? 'selected' : null ?>>Sulit</option>
                                                <option value="3" <?= old('rating') == '3' ? 'selected' : null ?>>Biasa</option>
                                                <option value="4" <?= old('rating') == '4' ? 'selected' : null ?>>Mudah</option>
                                                <option value="5" <?= old('rating') == '5' ? 'selected' : null ?>>Sangat Mudah</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label">Saran / Masukkan</label>
                                            <textarea name="keterangan" id="keterangan" cols="30" rows="10" class="form-control"><?= old('keterangan') ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="width: 75%;">
                                            <canvas id="canvas" height="300px"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">-</label>
                                            <button id="simpan" type="submit" class="btn btn-sm btn-block btn-success"><i class="fa fa-save"></i> Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>