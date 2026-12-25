<?php if ($lhkpn != null) : ?>
    <h4 class="text-center">
        <b>LHKPN TAHUN <?= $tahun ?></b>
    </h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Laporan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($lhkpn as $key => $value) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $value['nama'] ?></td>
                    <td><?= $value['jabatan'] ?></td>
                    <td><a href="<?= $value['laporan'] ?>" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-download"></i> Buka Disini</a></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php else : ?>
    <div class="callout callout-danger">
        <h4>Pesan</h4>
        <p>
            Laporan untuk tahun <b><?= $tahun ?></b> belum ada / tidak ditemukan.
        </p>
    </div>
<?php endif ?>