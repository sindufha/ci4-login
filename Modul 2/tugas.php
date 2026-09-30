<?php

class Kendaraan
{
    public $nomor;
    public $merk;
    public $jenis;
    public $hargaSewaPerHari;
    public $tersedia = true;

    public function statusKendaraan()
    {
        return $this->tersedia ? "Tersedia" : "Sedang disewa";
    }

    public function hitungBiayaSewa($lamaSewa)
    {
        return $this->hargaSewaPerHari * $lamaSewa;
    }

    public function tampilkanData()
    {
        echo "Nomor Kendaraan : " . $this->nomor . "<br>";
        echo "Merk : " . $this->merk . "<br>";
        echo "Jenis : " . $this->jenis . "<br>";
        echo "Harga Sewa per Hari : Rp " . number_format($this->hargaSewaPerHari, 0, ',', '.') . "<br>";
        echo "Status : " . $this->statusKendaraan() . "<br>";
    }
}

class Pelanggan
{
    public $id;
    public $nama;
    public $alamat;
    public $kendaraanDisewa = null;
    public $lamaSewa = 0;

    public function sewaKendaraan($kendaraan, $lamaSewa)
    {
        if ($this->kendaraanDisewa !== null) {
            return $this->nama . " masih mempunyai kendaraan yang disewa.";
        }

        if (!$kendaraan->tersedia) {
            return $kendaraan->merk . " tidak tersedia.";
        }

        if ($lamaSewa < 1) {
            return "Lama sewa minimal 1 hari.";
        }

        $kendaraan->tersedia = false;
        $this->kendaraanDisewa = $kendaraan;
        $this->lamaSewa = $lamaSewa;

        return $this->nama . " berhasil menyewa " . $kendaraan->merk .
            " selama " . $lamaSewa . " hari.";
    }

    public function kembalikanKendaraan()
    {
        if ($this->kendaraanDisewa === null) {
            return $this->nama . " tidak mempunyai kendaraan untuk dikembalikan.";
        }

        $namaKendaraan = $this->kendaraanDisewa->merk;
        $this->kendaraanDisewa->tersedia = true;
        $this->kendaraanDisewa = null;
        $this->lamaSewa = 0;

        return $namaKendaraan . " berhasil dikembalikan oleh " . $this->nama . ".";
    }

    public function tampilkanData()
    {
        echo "ID Pelanggan : " . $this->id . "<br>";
        echo "Nama : " . $this->nama . "<br>";
        echo "Alamat : " . $this->alamat . "<br>";

        if ($this->kendaraanDisewa !== null) {
            $totalBiaya = $this->kendaraanDisewa->hitungBiayaSewa($this->lamaSewa);

            echo "Kendaraan Disewa : " . $this->kendaraanDisewa->merk . "<br>";
            echo "Lama Sewa : " . $this->lamaSewa . " hari<br>";
            echo "Total Biaya : Rp " . number_format($totalBiaya, 0, ',', '.') . "<br>";
        } else {
            echo "Kendaraan Disewa : Tidak ada<br>";
        }
    }
}

$kendaraan1 = new Kendaraan();
$kendaraan1->nomor = "B 1234 ABC";
$kendaraan1->merk = "Toyota Avanza";
$kendaraan1->jenis = "Mobil";
$kendaraan1->hargaSewaPerHari = 350000;

$kendaraan2 = new Kendaraan();
$kendaraan2->nomor = "B 5678 XYZ";
$kendaraan2->merk = "Honda Vario";
$kendaraan2->jenis = "Motor";
$kendaraan2->hargaSewaPerHari = 100000;

$pelanggan1 = new Pelanggan();
$pelanggan1->id = "PLG001";
$pelanggan1->nama = "Andi";
$pelanggan1->alamat = "Jakarta";

$pelanggan2 = new Pelanggan();
$pelanggan2->id = "PLG002";
$pelanggan2->nama = "Budi";
$pelanggan2->alamat = "Depok";

$pesan1 = $pelanggan1->sewaKendaraan($kendaraan1, 3);
$pesan2 = $pelanggan2->sewaKendaraan($kendaraan2, 2);

echo "<h2>Sistem Rental Kendaraan</h2>";

echo "<b>Hasil Transaksi</b><br>";
echo $pesan1 . "<br>";
echo $pesan2 . "<br><br>";

echo "<b>Data Kendaraan 1</b><br>";
$kendaraan1->tampilkanData();
echo "<br>";

echo "<b>Data Kendaraan 2</b><br>";
$kendaraan2->tampilkanData();
echo "<br>";

echo "<b>Data Pelanggan 1</b><br>";
$pelanggan1->tampilkanData();
echo "<br>";

echo "<b>Data Pelanggan 2</b><br>";
$pelanggan2->tampilkanData();

?>
