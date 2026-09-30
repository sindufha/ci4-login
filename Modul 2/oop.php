<?php
class Mahasiswa
{
    public $nim;
    public $nama;
    public $prodi;
    public $semester;

    public function tampilkanData()
    {
        echo '<article class="kartu">';
        echo '<h2>' . htmlspecialchars($this->nama) . '</h2>';
        echo '<p><strong>NIM:</strong> ' . htmlspecialchars($this->nim) . '</p>';
        echo '<p><strong>Prodi:</strong> ' . htmlspecialchars($this->prodi) . '</p>';
        echo '<p><strong>Semester:</strong> ' . htmlspecialchars((string) $this->semester) . '</p>';
        echo '</article>';
    }
}

$mhs1 = new Mahasiswa();
$mhs1->nim = "23001";
$mhs1->nama = "Andi";
$mhs1->prodi = "Sistem Informasi";
$mhs1->semester = 4;

$mhs2 = new Mahasiswa();
$mhs2->nim = "23002";
$mhs2->nama = "Budi";
$mhs2->prodi = "Sistem Informasi";
$mhs2->semester = 2;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 2-7 - Pemrograman Berorientasi Objek</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; color: #1f2937; }
        h1, h2 { color: #1d4ed8; }
        .daftar { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
        .kartu { border: 1px solid #bfdbfe; border-radius: 10px; padding: 18px; background: #f8fbff; }
        .kartu p { margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 11px; border: 1px solid #d1d5db; text-align: left; }
        th { background: #dbeafe; }
    </style>
</head>
<body>
    <h1>Data Mahasiswa - PBO</h1>
    <div class="daftar">
        <?php $mhs1->tampilkanData(); ?>
        <?php $mhs2->tampilkanData(); ?>
    </div>

    <h2>Perbandingan Prosedural dan PBO</h2>
    <table>
        <thead>
            <tr><th>Pertanyaan</th><th>Prosedural</th><th>PBO</th></tr>
        </thead>
        <tbody>
            <tr><td>Apa fokus program?</td><td>Urutan proses atau fungsi</td><td>Object beserta data dan perilakunya</td></tr>
            <tr><td>Data berada di mana?</td><td>Di dalam variabel yang terpisah</td><td>Di dalam property object</td></tr>
            <tr><td>Fungsi/proses berada di mana?</td><td>Di dalam fungsi</td><td>Di dalam method class</td></tr>
            <tr><td>Apa yang menjadi pusat program?</td><td>Prosedur</td><td>Object</td></tr>
            <tr><td>Apa yang digunakan untuk membuat struktur?</td><td>Variabel dan fungsi</td><td>Class</td></tr>
        </tbody>
    </table>
</body>
</html>
