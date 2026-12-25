<ul class="nav navbar-nav">
    <li class=""><a href="<?= site_url('home') ?>">Home <span class="sr-only">(current)</span></a></li>
    <?php if ((session()->get('level') != 5) && (session()->get('level') != 12)) : ?>
        <?php if (session()->get('username') != '') : ?>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Laporan<span class="caret"></span></a>
                <ul class="dropdown-menu" role="menu">
                    <li><a href="<?= site_url('lhkpn') ?>">LHKPN</a></li>
                    <li><a href="<?= site_url('calk') ?>">CALK</a></li>
                    <li><a href="<?= site_url('dipa') ?>">DIPA</a></li>
                    <li><a href="<?= site_url('neraca') ?>">NERACA</a></li>
                    <li><a href="<?= site_url('rkakl') ?>">RKAK-L</a></li>
                    <li><a href="<?= site_url('tahunan') ?>">Laporan Tahunan</a></li>
                    <li><a href="<?= site_url('realisasianggaran') ?>">Laporan Realisasi Anggaran</a></li>
                    <li><a href="<?= site_url('asetinventaris') ?>">Daftar Aset dan Inventaris</a></li>
                    <li><a href="<?= site_url('informasipublik') ?>">Laporan Pelayanan Informasi Publik</a></li>
                    <li><a href="<?= site_url('pengaduan') ?>">Laporan Pelayanan Pengaduan</a></li>
                    <li><a href="<?= site_url('lhkasn') ?>">LHKASN</a></li>
                    <li><a href="<?= site_url('realisasipnbp') ?>">Realisasi PNBP</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Laporan Keuangan Perkara<span class="caret"></span></a>
                <ul class="dropdown-menu" role="menu">
                    <li><a href="<?= site_url('biayaperkara') ?>">Laporan Biaya Perkara</a></li>
                </ul>
            </li>
            <li><a href="<?= site_url('keuangan') ?>">Laporan Keuangan</a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">SAKIP<span class="caret"></span></a>
                <ul class="dropdown-menu" role="menu">
                    <li><a href="<?= site_url('lkjip') ?>">LKjIP</a></li>
                </ul>
            </li>
            <li><a href="<?= site_url('rating') ?>">Rating</a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Database <span class="caret"></span></a>
                <ul class="dropdown-menu" role="menu">
                    <li><a href="<?= site_url('pengguna') ?>">Pengguna</a></li>
                    <li><a href="<?= site_url('jabatan') ?>">Jabatan</a></li>
                    <li><a href="<?= site_url('pangkatgol') ?>">Pangkat Gol</a></li>
                </ul>
            </li>
        <?php endif ?>
    <?php else : ?>
        <li class=""><a href="<?= site_url('monitoring') ?>">Monitoring <span class="sr-only"></span></a></li>
    <?php endif ?>
</ul>