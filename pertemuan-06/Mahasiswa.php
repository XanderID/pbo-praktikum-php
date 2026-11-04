<?php
declare(strict_types=1);

// Parent Abstract Class Mahasiswa
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

abstract class Mahasiswa
{
    // Property private tetap menjaga enkapsulasi agar tidak diakses langsung dari luar
    private string $nim;
    private string $nama;
    private string $prodi;
    private int $semester;

    /**
     * Konstruktor parent menginisialisasi dan memvalidasi data identitas umum
     */
    public function __construct(string $nim, string $nama, string $prodi, int $semester)
    {
        $nimBersih   = trim($nim);
        $namaBersih  = trim($nama);
        $prodiBersih = trim($prodi);

        if ($nimBersih === '' || $namaBersih === '' || $prodiBersih === '') {
            throw new InvalidArgumentException("Identitas mahasiswa (NIM, Nama, dan Program Studi) wajib diisi.");
        }

        if (!ctype_digit($nimBersih)) {
            throw new InvalidArgumentException("NIM harus berupa digit angka numerik.");
        }

        if ($semester < 1 || $semester > 14) {
            throw new InvalidArgumentException("Semester harus berupa bilangan bulat antara 1 sampai 14.");
        }

        $this->nim      = $nimBersih;
        $this->nama     = $namaBersih;
        $this->prodi    = $prodiBersih;
        $this->semester = $semester;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getProdi(): string
    {
        return $this->prodi;
    }

    public function getSemester(): int
    {
        return $this->semester;
    }

    /**
     * Method abstrak yang mewajibkan seluruh class turunan mendefinisikan perhitungan biaya
     */
    abstract public function hitungBiaya(): int;

    /**
     * Method abstrak yang mengembalikan label kategori mahasiswa
     */
    abstract public function getJenis(): string;
}
