<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Dosen</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= site_url('dosen/update/' . $dsn['NIDN']) ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>NIDN</label><br>
        <input type="text" name="NIDN" value="<?= esc($dsn['NIDN']) ?>" readonly>
    </p>

    <p>
        <label>Nama Dosen</label><br>
        <input type="text" name="nama_dosen" maxlength="20" value="<?= old('nama_dosen', $dsn['nama_dosen']) ?>" required>
    </p>

    <p>
        <label>Program Studi</label><br>
        <input type="text" name="prodi" maxlength="100" value="<?= old('prodi', $dsn['prodi']) ?>" required>
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="<?= site_url('dosen') ?>">Batal</a>
</form>

<?= $this->endSection() ?>
