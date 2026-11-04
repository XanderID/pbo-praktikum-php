<?php
declare(strict_types=1);

// Repositori Data Mahasiswa berbasis Sesi PHP & Enkapsulasi
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi (Encapsulation)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/Mahasiswa.php';

class DataMahasiswa
{
    /**
     * Koleksi internal objek Mahasiswa terenkapsulasi
     * @var array<string, Mahasiswa>
     */
    private array $data = [];

    /**
     * Inisialisasi repositori dengan data array objek dari sesi
     * Jika kosong, sistem otomatis memuat data bawaan awal
     */
    public function __construct(?array $awal = null)
    {
        if ($awal !== null) {
            foreach ($awal as $item) {
                if ($item instanceof Mahasiswa) {
                    $this->data[$item->getNim()] = $item;
                }
            }
        } else {
            $this->muatDataAwal();
        }
    }

    /**
     * Menambahkan entitas mahasiswa baru ke repositori
     * Memeriksa keunikan NIM melalui getter getNim()
     */
    public function tambah(Mahasiswa $mahasiswa): bool
    {
        $nim = $mahasiswa->getNim();
        if (isset($this->data[$nim])) {
            return false; // NIM duplikat ditolak
        }
        $this->data[$nim] = $mahasiswa;
        return true;
    }

    /**
     * Mengembalikan seluruh koleksi objek mahasiswa aktif
     * @return array<string, Mahasiswa>
     */
    public function semua(): array
    {
        return $this->data;
    }

    /**
     * Mencari satu objek mahasiswa berdasarkan kunci NIM
     */
    public function cari(string $nim): ?Mahasiswa
    {
        $nimBersih = trim($nim);
        return $this->data[$nimBersih] ?? null;
    }

    /**
     * Memperbarui data objek mahasiswa pada kunci NIM yang sama
     * Aturan ketat enkapsulasi: NIM tidak dapat diganti melalui pembaruan
     */
    public function ubah(string $nimLama, Mahasiswa $mahasiswaBaru): bool
    {
        $nimLamaBersih = trim($nimLama);
        if (!isset($this->data[$nimLamaBersih])) {
            return false;
        }

        // Pastikan objek baru memiliki NIM yang identik dengan record yang diubah
        if ($mahasiswaBaru->getNim() !== $nimLamaBersih) {
            return false;
        }

        $this->data[$nimLamaBersih] = $mahasiswaBaru;
        return true;
    }

    /**
     * Menghapus record objek mahasiswa berdasarkan kunci NIM
     */
    public function hapus(string $nim): bool
    {
        $nimBersih = trim($nim);
        if (!isset($this->data[$nimBersih])) {
            return false;
        }
        unset($this->data[$nimBersih]);
        return true;
    }

    /**
     * Menghitung total data mahasiswa tersimpan
     */
    public function jumlah(): int
    {
        return count($this->data);
    }

    /**
     * Reset seluruh repositori ke data bawaan simulasi praktikum
     */
    public function reset(): void
    {
        $this->data = [];
        $this->muatDataAwal();
    }

    /**
     * Memuat data simulasi awal mahasiswa
     */
    private function muatDataAwal(): void
    {
        $dataDefault = [
            new Mahasiswa(
                nim: "2530521082",
                nama: "Muhamad Mulqi Adiyat Abdilah Ruswandi",
                fakultas: "Sains dan Teknologi",
                prodi: "Teknik Informatika",
                asalSekolah: "SMK Negeri 1 Sukabumi",
                semester: 3,
                hobi: "Pemrograman Web & Sistem Cerdas",
                agama: "Islam"
            ),
            new Mahasiswa(
                nim: "2530521015",
                nama: "Siti Nurhaliza",
                fakultas: "Sains dan Teknologi",
                prodi: "Teknik Informatika",
                asalSekolah: "SMA Negeri 3 Sukabumi",
                semester: 4,
                hobi: "Desain UI/UX & Literasi",
                agama: "Islam"
            ),
            new Mahasiswa(
                nim: "2530521040",
                nama: "Rian Hidayatulloh",
                fakultas: "Sains dan Teknologi",
                prodi: "Teknik Informatika",
                asalSekolah: "SMA Negeri 1 Cisaat",
                semester: 2,
                hobi: "Jaringan Komputer & IoT",
                agama: "Islam"
            ),
        ];

        foreach ($dataDefault as $mhs) {
            $this->data[$mhs->getNim()] = $mhs;
        }
    }
}
