<?php
$nim = "23001";
$nama = "Andi";
$prodi = "Sistem Informasi";
$semester = 4;

function tampilkanData($nim, $nama, $prodi, $semester)
{
    echo "<tr><th>NIM</th><td>" . htmlspecialchars($nim) . "</td></tr>";
    echo "<tr><th>Nama</th><td>" . htmlspecialchars($nama) . "</td></tr>";
    echo "<tr><th>Prodi</th><td>" . htmlspecialchars($prodi) . "</td></tr>";
    echo "<tr><th>Semester</th><td>" . htmlspecialchars((string) $semester) . "</td></tr>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 1 - Program Prosedural</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 40px auto; padding: 0 20px; color: #1f2937; }
        h1 { color: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #d1d5db; text-align: left; }
        th { width: 30%; background: #eff6ff; }
    </style>
</head>
<body>
    <h1>Data Mahasiswa - Prosedural</h1>
    <table>
        <?php tampilkanData($nim, $nama, $prodi, $semester); ?>
    </table>
</body>
</html>
