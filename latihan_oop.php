<?php
// Contoh class dan object sesuai Latihan 1 pada modul.
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $programStudi): void
    {
        $this->programStudi = $programStudi;
    }

    public function tampilkanData(): void
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<hr>";
    }
}

$m1 = new Mahasiswa("1001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("1002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("1003", "Citra", "Manajemen");

$m1->ubahProgramStudi("Rekayasa Perangkat Lunak");
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
