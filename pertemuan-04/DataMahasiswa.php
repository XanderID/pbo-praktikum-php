<?php
declare(strict_types=1);

// Class DataMahasiswa - Repository Pengelola Data Mahasiswa Berbasis OOP
// Modul Praktikum PBO Pertemuan 4: Constructor, Destructor, & Overloading
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/Mahasiswa.php';

class DataMahasiswa
{
    /** @var array<string, Mahasiswa> */
    private array $data = [];

    /**
     * Inisialisasi repositori data mahasiswa
     *
     * @param array $dataAwal Kumpulan objek Mahasiswa yang dipulihkan dari Session
     */
    public function __construct(array $dataAwal = [])
    {
        foreach ($dataAwal as $item) {
            if ($item instanceof Mahasiswa) {
                $this->data[$item->nim] = $item;
            }
        }

        // Jika repositori masih kosong, isi dengan data awal contoh praktikum
        if (empty($this->data)) {
            $this->muatDataAwal();
        }
    }

    /**
     * Mengisi data awal mahasiswa untuk keperluan praktikum
     */
    private function muatDataAwal(): void
    {
        $m1 = new Mahasiswa(
            nim: "2530521082",
            nama: "Muhamad Mulqi Adiyat Abdilah Ruswandi",
            fakultas: "Sains dan Teknologi",
            prodi: "Teknik Informatika",
            asalSekolah: "SMK Negeri 1 Sukabumi",
            semester: 3,
            hobi: "Coding & Desain Sistem",
            agama: "Islam"
        );
        $m1->ukuranJaket = "L";
        $m1->minatRiset = "Rekayasa Perangkat Lunak";
        $this->tambah($m1);

        $m2 = new Mahasiswa(
            nim: "2530521001",
            nama: "Alya Zahra Farida",
            fakultas: "Sains dan Teknologi",
            prodi: "Teknik Informatika",
            asalSekolah: "SMA Negeri 1 Sukabumi",
            semester: 3,
            hobi: "Membaca & Analisis Data",
            agama: "Islam"
        );
        $m2->ukuranJaket = "M";
        $this->tambah($m2);

        $m3 = new Mahasiswa(
            nim: "2530521015",
            nama: "Fauzan Azhim Pratama",
            fakultas: "Sains dan Teknologi",
            prodi: "Teknik Informatika",
            asalSekolah: "SMA Negeri 3 Sukabumi",
            semester: 3,
            hobi: "Keamanan Jaringan",
            agama: "Islam"
        );
        $m3->ukuranJaket = "XL";
        $this->tambah($m3);
    }

    /**
     * Menambahkan data mahasiswa baru ke dalam repositori
     *
     * @param Mahasiswa $m
     * @return bool True jika berhasil, false jika NIM sudah terdaftar
     */
    public function tambah(Mahasiswa $m): bool
    {
        if (isset($this->data[$m->nim])) {
            return false;
        }
        $this->data[$m->nim] = $m;
        return true;
    }

    /**
     * Mengambil seluruh koleksi objek mahasiswa
     *
     * @return array<string, Mahasiswa>
     */
    public function semua(): array
    {
        return $this->data;
    }

    /**
     * Mencari objek mahasiswa berdasarkan NIM
     *
     * @param string $nim
     * @return Mahasiswa|null Objek jika ditemukan, null jika tidak ada
     */
    public function cari(string $nim): ?Mahasiswa
    {
        return $this->data[$nim] ?? null;
    }

    /**
     * Memperbarui data objek mahasiswa
     *
     * @param string $nimLama
     * @param Mahasiswa $m Objek mahasiswa baru
     * @return bool
     */
    public function ubah(string $nimLama, Mahasiswa $m): bool
    {
        if (!isset($this->data[$nimLama])) {
            return false;
        }

        // Jika NIM diubah, pastikan NIM baru belum digunakan mahasiswa lain
        if ($m->nim !== $nimLama && isset($this->data[$m->nim])) {
            return false;
        }

        unset($this->data[$nimLama]);
        $this->data[$m->nim] = $m;
        return true;
    }

    /**
     * Menghapus record mahasiswa dari memori repositori
     *
     * @param string $nim
     * @return bool
     */
    public function hapus(string $nim): bool
    {
        if (!isset($this->data[$nim])) {
            return false;
        }
        unset($this->data[$nim]);
        return true;
    }

    /**
     * Menghitung total data mahasiswa yang tersimpan
     *
     * @return int
     */
    public function total(): int
    {
        return count($this->data);
    }
}
