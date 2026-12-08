<?php
declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

/**
 * Final Class LaporanPegawai
 *
 * Ditandai sebagai 'final class' agar tidak dapat diwariskan (di-extend) oleh class lain,
 * sehingga format dan logika pelaporan tetap konsisten dan terlindungi.
 * Mengakses data private milik objek Pegawai melalui public method (getter) sebagai
 * alternatif interaksi antar-class pengganti keyword 'friend' (yang tidak dimiliki PHP).
 * Menerima parameter bertipe parent class (Pegawai $pgw) untuk polymorphism.
 *
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 10
 */
final class LaporanPegawai
{
    /**
     * Mengambil data pegawai terstruktur via polymorphism & public getter.
     */
    public function tampilkanArray(Pegawai $pgw): array
    {
        return [
            'nip' => $pgw->getNip(),
            'nama' => $pgw->getNama(),
            'jenis' => $pgw->getJenis(),
            'gaji' => $pgw->hitungGaji(),
            'gaji_formatted' => 'Rp' . number_format($pgw->hitungGaji(), 0, ',', '.'),
            'rincian' => $pgw->getRincianKompensasi(),
        ];
    }

    /**
     * Menghasilkan satu baris teks ringkas untuk pegawai (CLI & preview).
     */
    public function formatRingkas(Pegawai $pgw): string
    {
        $gaji = 'Rp' . number_format($pgw->hitungGaji(), 0, ',', '.');
        return sprintf(
            '%s | %s | %s | %s',
            $pgw->getNip(),
            $pgw->getNama(),
            $pgw->getJenis(),
            $gaji
        );
    }

    /**
     * Menghitung total pengeluaran gaji seluruh objek Pegawai secara polimorfis.
     *
     * @param Pegawai[] $daftarPegawai
     */
    public function hitungTotalGaji(array $daftarPegawai): int
    {
        $total = 0;
        foreach ($daftarPegawai as $pgw) {
            if ($pgw instanceof Pegawai) {
                $total += $pgw->hitungGaji();
            }
        }
        return $total;
    }

    /**
     * Mencetak laporan tabel teks untuk seluruh array objek Pegawai.
     *
     * @param Pegawai[] $daftarPegawai
     */
    public function renderTabelCli(array $daftarPegawai): string
    {
        $out = "NIP   | Nama            | Jenis    | Gaji" . PHP_EOL;
        $out .= str_repeat('-', 52) . PHP_EOL;
        foreach ($daftarPegawai as $pgw) {
            if ($pgw instanceof Pegawai) {
                $gaji = 'Rp' . number_format($pgw->hitungGaji(), 0, ',', '.');
                $out .= sprintf(
                    "%-5s | %-15s | %-8s | %s" . PHP_EOL,
                    $pgw->getNip(),
                    $pgw->getNama(),
                    $pgw->getJenis(),
                    $gaji
                );
            }
        }
        return $out;
    }
}
