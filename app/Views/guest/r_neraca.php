<?php if ($neraca != null) : ?>
    <h4 class="text-center">
        <b>Neraca Tingkat Satuan Kerja TAHUN <?= $tahun ?></b>
    </h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>DIPA</th>
                <th>Bulan - Laporan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    DIPA 01
                </td>
                <td>
                    <table class="table table-bordered">
                        <?php
                        foreach ($neraca as $key => $value) : ?>
                            <tr>
                                <?php if ($value['dipa'] == '01') : ?>
                                    <td><?= $value['bulan'] ?></td>
                                    <td><a href="<?= $value['laporan'] ?>" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-download"></i> Buka Disini</a></td>
                                <?php endif ?>
                            </tr>
                        <?php endforeach ?>
                    </table>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    DIPA 04
                </td>
                <td>
                    <table class="table table-bordered">
                        <?php
                        foreach ($neraca as $key => $value) : ?>
                            <tr>
                                <?php if ($value['dipa'] == '04') : ?>
                                    <td><?= $value['bulan'] ?></td>
                                    <td><a href="<?= $value['laporan'] ?>" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-download"></i> Buka Disini</a></td>
                                <?php endif ?>
                            </tr>
                        <?php endforeach ?>
                    </table>
                </td>
            </tr>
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