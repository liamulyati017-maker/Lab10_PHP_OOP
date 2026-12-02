<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "<p>NIM: " . htmlspecialchars($this->nim)
            . "<br>Nama: " . htmlspecialchars($this->nama)
            . "<br>Program Studi: " . htmlspecialchars($this->programStudi) . "</p>";
    }
}

$daftar = [
    new Mahasiswa("0001", "Andi", "Teknik Informatika"),
    new Mahasiswa("0002", "Budi", "Sistem Informasi"),
    new Mahasiswa("0003", "Citra", "Teknik Industri"),
];

echo "<h3>Data awal</h3>";
foreach ($daftar as $mhs) $mhs->tampilkanData();

$daftar[1]->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah program studi Budi diubah (object lain tidak berubah)</h3>";
foreach ($daftar as $mhs) $mhs->tampilkanData();
