<?php
declare(strict_types=1);

// Entitas Model Mahasiswa berbasis Enkapsulasi Murni
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi (Encapsulation)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

class Mahasiswa
{
    // Seluruh atribut inti dideklarasikan private agar terlindung dari manipulasi luar class
    private string $nim;
    private string $nama;
    private string $fakultas;
    private string $prodi;
    private string $asalSekolah;
    private int $semester;
    private string $hobi;
    private string $agama;

    // Daftar whitelist agama resmi yang diakui
    private const DAFTAR_AGAMA_VALID = [
        'Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'
    ];

    /**
     * Konstruktor membentuk keadaan awal objek yang valid
     * Menggunakan validasi gerbang setter untuk mencegah duplikasi aturan bisnis
     */
    public function __construct(
        string $nim,
        string $nama,
        string $fakultas = "Sains dan Teknologi",
        string $prodi = "Teknik Informatika",
        string $asalSekolah = "Belum diisi",
        int $semester = 1,
        string $hobi = "-",
        string $agama = "Islam"
    ) {
        $nimBersih = trim($nim);
        if ($nimBersih === '') {
            throw new InvalidArgumentException("NIM wajib diisi dan tidak boleh hanya berisi spasi.");
        }
        if (!ctype_digit($nimBersih)) {
            throw new InvalidArgumentException("NIM harus berupa digit angka numerik yang valid.");
        }
        $this->nim = $nimBersih;

        // Memanggil setter untuk memastikan konsistensi aturan validasi
        $this->setNama($nama);
        $this->setFakultas($fakultas);
        $this->setProdi($prodi);
        $this->setAsalSekolah($asalSekolah);
        $this->setSemester($semester);
        $this->setHobi($hobi);
        $this->setAgama($agama);
    }

    // ==========================================
    // GETTER (Gerbang Pembacaan Nilai State)
    // ==========================================

    /**
     * Mengembalikan NIM mahasiswa (Read-only identitas)
     */
    public function getNim(): string
    {
        return $this->nim;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getFakultas(): string
    {
        return $this->fakultas;
    }

    public function getProdi(): string
    {
        return $this->prodi;
    }

    public function getAsalSekolah(): string
    {
        return $this->asalSekolah;
    }

    public function getSemester(): int
    {
        return $this->semester;
    }

    public function getHobi(): string
    {
        return $this->hobi;
    }

    public function getAgama(): string
    {
        return $this->agama;
    }

    // ==========================================
    // SETTER (Gerbang Modifikasi & Validasi Bisnis)
    // ==========================================

    /**
     * CATATAN ARSITEKTUR ENKAPSULASI:
     * Method setNim() sengaja TIDAK DISEDIAKAN.
     * NIM diperlakukan sebagai immutable identifier (identitas tetap) setelah objek dibuat,
     * sehingga integritas indexing pada repository dan basis data tetap konsisten.
     */

    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            throw new InvalidArgumentException("Nama mahasiswa wajib diisi.");
        }
        if (mb_strlen($namaBersih) < 3) {
            throw new InvalidArgumentException("Nama mahasiswa minimal terdiri dari 3 karakter.");
        }
        $this->nama = $namaBersih;
    }

    public function setFakultas(string $fakultas): void
    {
        $fakultasBersih = trim($fakultas);
        if ($fakultasBersih === '') {
            throw new InvalidArgumentException("Fakultas wajib diisi.");
        }
        $this->fakultas = $fakultasBersih;
    }

    public function setProdi(string $prodi): void
    {
        $prodiBersih = trim($prodi);
        if ($prodiBersih === '') {
            throw new InvalidArgumentException("Program studi wajib diisi.");
        }
        $this->prodi = $prodiBersih;
    }

    public function setAsalSekolah(string $asalSekolah): void
    {
        $sekolahBersih = trim($asalSekolah);
        $this->asalSekolah = ($sekolahBersih !== '') ? $sekolahBersih : 'Belum diisi';
    }

    public function setSemester(int $semester): void
    {
        if ($semester < 1 || $semester > 14) {
            throw new InvalidArgumentException("Semester harus berupa bilangan bulat antara 1 sampai 14.");
        }
        $this->semester = $semester;
    }

    public function setHobi(string $hobi): void
    {
        $hobiBersih = trim($hobi);
        $this->hobi = ($hobiBersih !== '') ? $hobiBersih : '-';
    }

    public function setAgama(string $agama): void
    {
        $agamaBersih = trim($agama);
        if (!in_array($agamaBersih, self::DAFTAR_AGAMA_VALID, true)) {
            throw new InvalidArgumentException("Pilihan agama tidak valid atau di luar daftar yang diizinkan.");
        }
        $this->agama = $agamaBersih;
    }

    /**
     * Helper representasi data dalam bentuk array untuk serialisasi atau inspeksi
     */
    public function toArray(): array
    {
        return [
            'nim'         => $this->nim,
            'nama'        => $this->nama,
            'fakultas'    => $this->fakultas,
            'prodi'       => $this->prodi,
            'asalSekolah' => $this->asalSekolah,
            'semester'    => $this->semester,
            'hobi'        => $this->hobi,
            'agama'       => $this->agama,
        ];
    }
}
