<?php if ($realisasi_pnbp != null) : ?>
    <?php foreach ($realisasi_pnbp as $key => $value) : ?>
        <h4 class="text-center">
            <b>LAPORAN REALISASI PENERIMAAN NEGARA BUKAN PAJAK <br>
                DIREKTORAT JENDERAL PERADILAN AGAMA <br>
                PENGADILAN AGAMA GORONTALO <br>
                PERIODE <?= $semester ?> TAHUN <?= $tahun ?></b>
        </h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>MAP</th>
                    <th>URAIAN JENIS PENERIMAAN NEGARA BUKAN PAJAK</th>
                    <th>UMUM (Rp)</th>
                    <th>FUNGSIONAL (Rp)</th>
                    <th>JUMLAH (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_umum = 0;
                $total_fungsional = 0;
                $total_jumlah = 0;
                ?>
                <?php $no = 1;
                $this->db = \Config\Database::connect();
                $detail = $this->db->table('realisasi_pnbp_detail')
                    ->select('*')
                    ->where('id_realisasi_pnbp', $value['id'])
                    ->get()
                    ->getResultArray();
                foreach ($detail as $key => $data) : ?>
                    <?php
                    $total_umum += str_replace(',', '', $data['umum']);
                    $total_fungsional += str_replace(',', '', $data['fungsional']);
                    $total_jumlah += str_replace(',', '', $data['jumlah']);
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['map'] ?></td>
                        <td><?= $data['uraian_jenis_pnbp'] ?></td>
                        <td><?= $data['umum'] ?></td>
                        <td><?= $data['fungsional'] ?></td>
                        <td><?= $data['jumlah'] ?></td>
                    </tr>
                <?php endforeach ?>
                <tr>
                    <th colspan="3">Total</th>
                    <th><?= number_format($total_umum, 2) ?></th>
                    <th><?= number_format($total_fungsional, 2) ?></th>
                    <th><?= number_format($total_jumlah, 2) ?></th>
                </tr>
            </tbody>
        </table>
    <?php endforeach ?>
<?php else : ?>
    <div class="callout callout-danger">
        <h4>Pesan</h4>
        <p>
            Laporan untuk <b><?= $semester ?></b> tahun <b><?= $tahun ?></b> belum ada / tidak ditemukan.
        </p>
    </div>
<?php endif ?>