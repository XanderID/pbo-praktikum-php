<?php
declare(strict_types=1);

/**
 * Class Pegawai (Parent Class Entitas Pegawai)
 *
 * Menerapkan enkapsulasi properti private ($nip, $nama), properti protected ($gajiPokok)
 * agar dapat diakses oleh subclass, method final getNip() untuk mengunci identitas NIP
 * dari overriding, serta method hitungGaji() dan getJenis() yang dapat di-override
 * secara polimorfis oleh subclass PegawaiTetap dan PegawaiKontrak.
 *
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 10
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */
class Pegawai
{
    private string $nip;
    private string $nama;
    protected int $gajiPokok;

    public function __construct(string $nip, string $nama, int $gajiPokok = 4000000)
    {
        $nipBersih = trim($nip);
        $namaBersih = trim($nama);

        if ($nipBersih === '') {
            throw new InvalidArgumentException('NIP pegawai tidak boleh kosong.');
        }
        if ($namaBersih === '') {
            throw new InvalidArgumentException('Nama pegawai tidak boleh kosong.');
        }
        if ($gajiPokok < 0) {
            throw new InvalidArgumentException('Gaji pokok tidak boleh bernilai negatif.');
        }

        $this->nip = $nipBersih;
        $this->nama = $namaBersih;
        $this->gajiPokok = $gajiPokok;
    }

    /**
     * Final Method: NIP adalah identitas unik pegawai yang mutlak tidak boleh
     * diubah implementasinya (di-override) oleh class turunan manapun.
     */
    final public function getNip(): string
    {
        return $this->nip;
    }

    /**
     * Getter public sebagai alternatif akses terkontrol (pengganti Friend C++).
     */
    public function getNama(): string
    {
        return $this->nama;
    }

    /**
     * Setter defensif untuk memperbarui nama pegawai secara aman.
     */
    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            throw new InvalidArgumentException('Nama pegawai baru tidak boleh kosong.');
        }
        $this->nama = $namaBersih;
    }

    public function getGajiPokok(): int
    {
        return $this->gajiPokok;
    }

    public function setGajiPokok(int $gajiPokok): void
    {
        if ($gajiPokok < 0) {
            throw new InvalidArgumentException('Gaji pokok tidak boleh bernilai negatif.');
        }
        $this->gajiPokok = $gajiPokok;
    }

    /**
     * Method non-final: Dapat di-override oleh subclass sesuai komponen kompensasi.
     */
    public function hitungGaji(): int
    {
        return $this->gajiPokok;
    }

    /**
     * Mengembalikan kategori jenis kepegawaian.
     */
    public function getJenis(): string
    {
        return 'Umum';
    }

    /**
     * Mengembalikan keterangan rincian komponen gaji.
     */
    public function getRincianKompensasi(): string
    {
        return 'Gaji Dasar: Rp' . number_format($this->gajiPokok, 0, ',', '.');
    }

    /**
     * Mengembalikan representasi array asosiatif data pegawai.
     */
    public function toArray(): array
    {
        return [
            'nip' => $this->getNip(),
            'nama' => $this->getNama(),
            'jenis' => $this->getJenis(),
            'gaji_pokok' => $this->getGajiPokok(),
            'total_gaji' => $this->hitungGaji(),
            'rincian' => $this->getRincianKompensasi(),
        ];
    }
}
