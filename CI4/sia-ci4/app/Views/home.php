<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Selamat Datang di Sistem Informasi Akademik (SIAKAD)</h2>
<p>Aplikasi pengelolaan data akademik Program Studi Sistem Informasi berbasis CodeIgniter 4.</p>

<ul>
    <li><a href="<?= site_url('mahasiswa') ?>">Kelola Data Mahasiswa</a></li>
    <li><a href="<?= site_url('dosen') ?>">Kelola Data Dosen</a></li>
    <li><a href="<?= site_url('mata-kuliah') ?>">Kelola Data Mata Kuliah</a></li>
    <li><a href="<?= site_url('tentang') ?>">Tentang / Biodata Mahasiswa</a></li>
</ul>

<?= $this->endSection() ?>
