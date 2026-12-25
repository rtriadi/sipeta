<?php if ($realisasi_anggaran != null) : ?>
    <?php foreach ($realisasi_anggaran as $key => $value) : ?>
        <h4 class="text-center">
            <b>LAPORAN REALISASI PENYERAPAN ANGGARAN DIPA SATUAN KERJA <br>
                BULAN <?= $bulan ?> TAHUN <?= $tahun ?></b>
        </h4>
        <table class="table table-bordered">
            <tr>
                <td width="15%">Satuan Kerja</td>
                <td>: <?= $value['satuan_kerja'] ?></td>
            </tr>
            <tr>
                <td>K/L</td>
                <td>: <?= $value['k_l'] ?></td>
            </tr>
            <tr>
                <td>Unit Organisasi</td>
                <td>: <?= $value['unit_organisasi'] ?></td>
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
                <?php $number = 1;
                $this->db = \Config\Database::connect();
                $detail = $this->db->table('realisasi_anggaran_detail')
                    ->select('*')
                    ->where('id_realisasi_anggaran', $value['id'])
                    ->get()
                    ->getResultArray();
                $counter = 0;
                foreach ($detail as $key => $data) : ?>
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
    <?php endforeach ?>
<?php else : ?>
    <div class="callout callout-danger">
        <h4>Pesan</h4>
        <p>
            Laporan untuk bulan <b><?= $bulan ?></b> tahun <b><?= $tahun ?></b> belum ada / tidak ditemukan.
        </p>
    </div>
<?php endif ?>