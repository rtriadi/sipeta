<?= $this->extend('layout/v_template_pencarian') ?>
<?= $this->section('contents') ?>
<center><b>
        <h2>DAFTAR API APLIKASI SIPETA</h2>
    </b></center>
<table class="table table-stiped table-bordered">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama API</th>
            <th>Link</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1.</td>
            <td>Laporan Aset dan Inventaris</td>
            <td>
                <a href="<?= site_url() ?>api?kode=asetinventaris&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=asetinventaris&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>2.</td>
            <td>Laporan CALK</td>
            <td>
                <a href="<?= site_url() ?>api?kode=calk&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=calk&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>3.</td>
            <td>Laporan DIPA</td>
            <td>
                <a href="<?= site_url() ?>api?kode=dipa&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=dipa&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>4.</td>
            <td>Laporan Keuangan</td>
            <td>
                <a href="<?= site_url() ?>api?kode=keuangan&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=keuangan&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>5.</td>
            <td>Laporan Biaya Perkara</td>
            <td>
                <a href="<?= site_url() ?>api?kode=keuangan_perkara&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=keuangan_perkara&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>6.</td>
            <td>LHKASN</td>
            <td>
                <a href="<?= site_url() ?>api?kode=lhkasn&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=lhkasn&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>7.</td>
            <td>LHKPN</td>
            <td>
                <a href="<?= site_url() ?>api?kode=lhkpn&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=lhkpn&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>8.</td>
            <td>LKjIP</td>
            <td>
                <a href="<?= site_url() ?>api?kode=lkjip&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=lkjip&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>9.</td>
            <td>Laporan Neraca</td>
            <td>
                <a href="<?= site_url() ?>api?kode=neraca&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=neraca&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>10.</td>
            <td>Laporan Pengaduan</td>
            <td>
                <a href="<?= site_url() ?>api?kode=pengaduan&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=pengaduan&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>11.</td>
            <td>Laporan Permohonan Informasi</td>
            <td>
                <a href="<?= site_url() ?>api?kode=permohonan_informasi&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=permohonan_informasi&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>12.</td>
            <td>Laporan Realisasi Anggaran</td>
            <td>
                <a href="<?= site_url() ?>api?kode=realisasi_anggaran&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=realisasi_anggaran&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>13.</td>
            <td>Laporan Realisasi PNBP</td>
            <td>
                <a href="<?= site_url() ?>api?kode=realisasi_pnbp&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=realisasi_pnbp&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>14.</td>
            <td>Laporan RKAK-L</td>
            <td>
                <a href="<?= site_url() ?>api?kode=rkakl&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=rkakl&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
        <tr>
            <td>15.</td>
            <td>Laporan Tahunan</td>
            <td>
                <a href="<?= site_url() ?>api?kode=tahunan&tahun=<?= date('Y') ?>" target="_blank" rel="noopener noreferrer"><?= site_url() ?>api?kode=tahunan&tahun=<?= date('Y') ?></a>
            </td>
        </tr>
    </tbody>
</table>
<?= $this->endSection() ?>