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
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Data <?= $child ?></h3>
            <a href="<?= site_url('/pengguna/create') ?>" class="btn btn-sm btn-success pull-right"><i class="fa fa-plus"></i> Tambah</a>
        </div>
        <div class="box-body table-responsive">
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success background-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled text-white"></i>
                    </button>
                    <strong>Berhasil!</strong> <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif ?>
            <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>NIP / Username</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="25%"><i class="fa fa-cogs"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($pengguna as $data) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['nip'] . ' / ' . $data['username'] ?></td>
                            <td><?= $data['nama'] ?></td>
                            <td><?= $data['status'] == 1 ? '<label class="label label-success">aktif</label>' : '<label class="label label-danger">tidak aktif</label>' ?></td>
                            <td><?= $data['keterangan'] ?></td>
                            <td align="center">
                                <button id="detail" type="button" class="btn btn-sm btn-info" data-target="#detail-pengguna" data-toggle="modal" data-nip="<?= $data['nip'] ?>" data-nama="<?= $data['nama'] ?>" data-jabatan="<?= $data['jabatan'] ?>" data-pangkat_gol="<?= $data['pangkat_gol'] ?>" data-foto="<?= $data['foto'] ?>"><i class="fa fa-eye"></i> Detail</button>
                                <a href="<?= site_url('/pengguna/edit/' . $data['id']) ?>" class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i> Edit</a>
                                <a href="<?= site_url('/pengguna/destroy/' . $data['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fa fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="detail-pengguna" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <h4 class="sub-title">Detail Pengguna</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th>NIP</th>
                            <td>
                                <span id="nip"></span>
                            </td>
                            <td rowspan="4" width="25%">
                                <img id="foto" class="img img-fluid" width="150px">
                            </td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>
                                <span id="nama"></span>
                            </td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>
                                <span id="jabatan"></span>
                            </td>
                        </tr>
                        <tr>
                            <th>Pangkat/Gol</th>
                            <td>
                                <span id="pangkat_gol"></span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>