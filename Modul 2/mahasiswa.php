<?php
class Buku
{
    public $kode;
    public $judul;
    public $penulis;
    public $tahun;

    public function tampilkanData()
    {
        echo '<article class="kartu">';
        echo '<h3>' . htmlspecialchars($this->judul) . '</h3>';
        echo '<p><strong>Kode:</strong> ' . htmlspecialchars($this->kode) . '</p>';
        echo '<p><strong>Penulis:</strong> ' . htmlspecialchars($this->penulis) . '</p>';
        echo '<p><strong>Tahun:</strong> ' . htmlspecialchars((string) $this->tahun) . '</p>';
        echo '</article>';
    }
}

$buku1 = new Buku();
$buku1->kode = "BK001";
$buku1->judul = "Dasar Pemrograman PHP";
$buku1->penulis = "Rina Sari";
$buku1->tahun = 2024;

$buku2 = new Buku();
$buku2->kode = "BK002";
$buku2->judul = "Pemrograman Berorientasi Objek";
$buku2->penulis = "Dedi Kurniawan";
$buku2->tahun = 2025;

class Mahasiswa
{
    public $nim;
    public $nama;
    public $prodi;
    public $nilai;

    public function tentukanGrade()
    {
        if ($this->nilai >= 80) {
            return "A";
        } elseif ($this->nilai >= 70) {
            return "B";
        } elseif ($this->nilai >= 60) {
            return "C";
        } elseif ($this->nilai >= 50) {
            return "D";
        }

        return "E";
    }

    public function tampilkanData()
    {
        echo '<article class="kartu">';
        echo '<h3>' . htmlspecialchars($this->nama) . '</h3>';
        echo '<p><strong>NIM:</strong> ' . htmlspecialchars($this->nim) . '</p>';
        echo '<p><strong>Prodi:</strong> ' . htmlspecialchars($this->prodi) . '</p>';
        echo '<p><strong>Nilai:</strong> ' . htmlspecialchars((string) $this->nilai) . '</p>';
        echo '<p><strong>Grade:</strong> ' . htmlspecialchars($this->tentukanGrade()) . '</p>';
        echo '</article>';
    }
}

$mhs1 = new Mahasiswa();
$mhs1->nim = "23001";
$mhs1->nama = "Andi";
$mhs1->prodi = "Sistem Informasi";
$mhs1->nilai = 85;

$mhs2 = new Mahasiswa();
$mhs2->nim = "23002";
$mhs2->nama = "Budi";
$mhs2->prodi = "Sistem Informasi";
$mhs2->nilai = 73;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 8-9 - Studi Kasus PBO</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; color: #1f2937; }
        h1, h2, h3 { color: #1d4ed8; }
        section { margin-bottom: 34px; }
        .daftar { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
        .kartu { border: 1px solid #bfdbfe; border-radius: 10px; padding: 18px; background: #f8fbff; }
        .kartu p { margin: 8px 0; }
    </style>
</head>
<body>
    <h1>Studi Kasus PBO</h1>

    <section>
        <h2>Sistem Data Buku</h2>
        <div class="daftar">
            <?php $buku1->tampilkanData(); ?>
            <?php $buku2->tampilkanData(); ?>
        </div>
    </section>

    <section>
        <h2>Sistem Mahasiswa</h2>
        <div class="daftar">
            <?php $mhs1->tampilkanData(); ?>
            <?php $mhs2->tampilkanData(); ?>
        </div>
    </section>
</body>
</html>
