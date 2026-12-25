<?php if ($tahunan != null) : ?>
    <h4 class="text-center">
        <b>Laporan Tahunan Tahun <?= $tahun ?></b>
    </h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>Nama</th>
                <th>Tanggal Upload</th>
                <th>Laporan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($tahunan as $key => $value) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $value['nama'] ?></td>
                    <td><?php
                    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($value['created_at']);
    echo date('d', $timestamp) . ' ' .
         $bulan[(int)date('n', $timestamp)] . ' ' .
         date('Y', $timestamp);
                    ?></td>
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