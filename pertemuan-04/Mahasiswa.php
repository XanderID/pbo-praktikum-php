<?php
declare(strict_types=1);

// Class Mahasiswa - Entity Data Mahasiswa
// Modul Praktikum PBO Pertemuan 4: Constructor, Destructor, & Overloading
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

class Mahasiswa
{
    // Wadah penyimpanan atribut dinamis yang tidak dideklarasikan secara eksplisit
    private array $atributTambahan = [];

    /**
     * Constructor: Menyiapkan keadaan awal objek saat instansiasi (new).
     * Menerapkan Constructor Property Promotion PHP 8+ dengan nilai default.
     *
     * @param string $nim
     * @param string $nama
     * @param string $fakultas
     * @param string $prodi
     * @param string $asalSekolah
     * @param int    $semester
     * @param string $hobi
     * @param string $agama
     * @throws InvalidArgumentException Jika data awal tidak valid
     */
    public function __construct(
        public string $nim,
        public string $nama,
        public string $fakultas = "Sains dan Teknologi",
        public string $prodi = "Teknik Informatika",
        public string $asalSekolah = "Belum diisi",
        public int $semester = 1,
        public string $hobi = "-",
        public string $agama = "Islam"
    ) {
        $nimBersih = trim($nim);
        $namaBersih = trim($nama);

        if ($nimBersih === '' || $namaBersih === '') {
            throw new InvalidArgumentException("NIM dan Nama Mahasiswa tidak boleh kosong.");
        }

        if ($semester < 1 || $semester > 14) {
            throw new InvalidArgumentException("Tingkat semester harus berada pada rentang 1 sampai 14.");
        }
    }

    /**
     * Mengembalikan ringkasan data mahasiswa
     */
    public function ringkasan(): string
    {
        return $this->nim . ' - ' . $this->nama . ' (' . $this->prodi . ', Semester ' . $this->semester . ')';
    }

    /**
     * Mengembalikan profil lengkap mahasiswa
     */
    public function profilLengkap(): string
    {
        return sprintf(
            "%s | %s | %s - %s | Semester %d | Agama: %s | Asal: %s",
            $this->nim,
            $this->nama,
            $this->fakultas,
            $this->prodi,
            $this->semester,
            $this->agama,
            $this->asalSekolah
        );
    }

    // --- Property Overloading (Magic Methods) ---

    public function __set(string $namaProperty, mixed $nilai): void
    {
        $this->atributTambahan[$namaProperty] = $nilai;
    }

    public function __get(string $namaProperty): mixed
    {
        return $this->atributTambahan[$namaProperty] ?? null;
    }

    public function __isset(string $namaProperty): bool
    {
        return isset($this->atributTambahan[$namaProperty]);
    }

    public function __unset(string $namaProperty): void
    {
        unset($this->atributTambahan[$namaProperty]);
    }

    /**
     * Mengambil seluruh atribut dinamis tambahan yang tersimpan
     *
     * @return array
     */
    public function getAtributTambahan(): array
    {
        return $this->atributTambahan;
    }

    // --- Method Overloading (Magic Method __call) ---

    public function __call(string $namaMethod, array $argumen): mixed
    {
        // Menyediakan alias method dinamis yang diizinkan
        if ($namaMethod === 'profilSingkat' && count($argumen) === 0) {
            return $this->ringkasan();
        }

        if ($namaMethod === 'sapaMahasiswa') {
            $panggilan = $argumen[0] ?? 'Rekan';
            return "Halo, " . $panggilan . " " . $this->nama . " dari program studi " . $this->prodi . "!";
        }

        throw new BadMethodCallException("Method tidak tersedia atau tidak diizinkan: " . $namaMethod);
    }

    /**
     * Destructor: Berjalan saat objek dihapus dari memori atau siklus request berakhir
     */
    public function __destruct()
    {
        // Dicatat ke log demonstrasi siklus hidup objek jika mode demo aktif
        if (defined('DEMO_LIFECYCLE') && DEMO_LIFECYCLE) {
            error_log("Siklus Objek Selesai [Destructor]: Mahasiswa " . $this->nim . " (" . $this->nama . ")");
        }
    }
}
