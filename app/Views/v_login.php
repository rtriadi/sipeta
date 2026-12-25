<?= $this->extend('layout/v_template.php') ?>
<?= $this->section('contents') ?>
<div class="login-box">
    <div class="text-center" style="margin-top: 25%; margin-bottom: 20px;">
        <img src="<?= site_url('assets/pin.png') ?>" width="100px">
        <img src="<?= site_url('assets/logo.png') ?>" width="85px">
    </div>
    <div class="login-logo">
        <a href="#"><b>Login</b> SIPETA</a>
    </div>
    <div class="login-box-body">
        <p class="login-box-msg">Silahkan Login</p>
        <?php
        $errors = session()->getFlashdata('errors');
        if (!empty($errors)) : ?>
            <div class="alert alert-danger" role="alert">
                <ul>
                    <?php foreach ($errors as $key => $value) : ?>
                        <li><?= esc($value) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-warning" role="alert">
                <?= session()->getFlashdata('pesan') ?>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif ?>
        <?= form_open('/auth/cek_login') ?>
        <div class="form-group has-feedback">
            <input type="text" class="form-control" placeholder="Username" name="username">
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Password" name="password">
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <button type="submit" class="btn btn-primary btn-block btn-flat">Log In</button>
            </div>
        </div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>