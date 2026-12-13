<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Mata Kuliah</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color: red;"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= site_url('mata-kuliah/update/' . $mk['kode']) ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>Kode Mata Kuliah</label><br>
        <input type="text" name="kode" value="<?= esc($mk['kode']) ?>" readonly>
    </p>

    <p>
        <label>Nama Mata Kuliah</label><br>
        <input type="text" name="nama_matkul" maxlength="20" value="<?= old('nama_matkul', $mk['nama_matkul']) ?>" required>
    </p>

    <p>
        <label>SKS</label><br>
        <input type="number" name="sks" min="1" max="6" value="<?= old('sks', $mk['sks']) ?>" required>
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="<?= site_url('mata-kuliah') ?>">Batal</a>
</form>

<?= $this->endSection() ?>
