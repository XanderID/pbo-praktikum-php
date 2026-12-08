<?php
declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

/**
 * Class PegawaiTetap (Subclass Turunan Pegawai)
 *
 * Mewarisi class Pegawai dan mewarisi method final getNip() tanpa dapat meng-override-nya,
 * namun melakukan overriding terhadap method hitungGaji() dan getJenis() untuk
 * menyertakan komponen tunjangan tetap bulanan.
 *
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 10
 */
class PegawaiTetap extends Pegawai
{
    private int $tunjanganTetap;

    public function __construct(
        string $nip,
        string $nama,
        int $gajiPokok = 5000000,
        int $tunjanganTetap = 1000000
    ) {
        parent::__construct($nip, $nama, $gajiPokok);

        if ($tunjanganTetap < 0) {
            throw new InvalidArgumentException('Tunjangan tetap tidak boleh bernilai negatif.');
        }

        $this->tunjanganTetap = $tunjanganTetap;
    }

    public function getTunjanganTetap(): int
    {
        return $this->tunjanganTetap;
    }

    public function setTunjanganTetap(int $tunjanganTetap): void
    {
        if ($tunjanganTetap < 0) {
            throw new InvalidArgumentException('Tunjangan tetap tidak boleh bernilai negatif.');
        }
        $this->tunjanganTetap = $tunjanganTetap;
    }

    /**
     * Overriding hitungGaji(): Menggabungkan gaji pokok (protected parent) dan tunjangan tetap.
     */
    public function hitungGaji(): int
    {
        return $this->gajiPokok + $this->tunjanganTetap;
    }

    public function getJenis(): string
    {
        return 'Tetap';
    }

    public function getRincianKompensasi(): string
    {
        return 'Pokok Rp' . number_format($this->gajiPokok, 0, ',', '.')
            . ' + Tunjangan Rp' . number_format($this->tunjanganTetap, 0, ',', '.');
    }
}
