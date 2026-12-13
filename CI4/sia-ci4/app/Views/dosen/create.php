<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Tambah Dosen</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= site_url('dosen/store') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>NIDN</label><br>
        <input type="text" name="NIDN" maxlength="10" value="<?= old('NIDN') ?>" required>
    </p>

    <p>
        <label>Nama Dosen</label><br>
        <input type="text" name="nama_dosen" maxlength="20" value="<?= old('nama_dosen') ?>" required>
    </p>

    <p>
        <label>Program Studi</label><br>
        <input type="text" name="prodi" maxlength="100" value="<?= old('prodi') ?>" required>
    </p>

    <button type="submit">Simpan</button>
    <a href="<?= site_url('dosen') ?>">Batal</a>
</form>

<?= $this->endSection() ?>
