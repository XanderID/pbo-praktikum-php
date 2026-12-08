<?php
declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

/**
 * Class PegawaiKontrak (Subclass Turunan Pegawai)
 *
 * Mewarisi class Pegawai dan meng-override method hitungGaji() serta getJenis()
 * untuk menghitung kompensasi pegawai kontrak (honor dasar + bonus kontrak).
 *
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 10
 */
class PegawaiKontrak extends Pegawai
{
    private int $bonusKontrak;

    public function __construct(
        string $nip,
        string $nama,
        int $honorDasar = 3500000,
        int $bonusKontrak = 500000
    ) {
        parent::__construct($nip, $nama, $honorDasar);

        if ($bonusKontrak < 0) {
            throw new InvalidArgumentException('Bonus kontrak tidak boleh bernilai negatif.');
        }

        $this->bonusKontrak = $bonusKontrak;
    }

    public function getBonusKontrak(): int
    {
        return $this->bonusKontrak;
    }

    public function setBonusKontrak(int $bonusKontrak): void
    {
        if ($bonusKontrak < 0) {
            throw new InvalidArgumentException('Bonus kontrak tidak boleh bernilai negatif.');
        }
        $this->bonusKontrak = $bonusKontrak;
    }

    /**
     * Overriding hitungGaji(): Menghitung honor dasar kontrak ditambah bonus kontrak.
     */
    public function hitungGaji(): int
    {
        return $this->gajiPokok + $this->bonusKontrak;
    }

    public function getJenis(): string
    {
        return 'Kontrak';
    }

    public function getRincianKompensasi(): string
    {
        return 'Honor Rp' . number_format($this->gajiPokok, 0, ',', '.')
            . ' + Bonus Rp' . number_format($this->bonusKontrak, 0, ',', '.');
    }
}
