<?php
declare(strict_types=1);

/**
 * Latihan Mandiri 1 & 2 (Panduan DOCX Praktikum 08):
 * Pengembangan Kalkulator 4 Argumen dan Analisis Exception tambah(10)
 * 
 * Soal:
 * 1. Ubah Kalkulator agar menerima empat argumen untuk method tambah().
 * 2. Jalankan tambah(10) dan jelaskan mengapa muncul exception.
 */

class KalkulatorLatihan
{
    public function __call(string $namaMethod, array $argumen): mixed
    {
        if ($namaMethod === "tambah") {
            $jml = count($argumen);
            if ($jml === 2) {
                return $argumen[0] + $argumen[1];
            }
            if ($jml === 3) {
                return $argumen[0] + $argumen[1] + $argumen[2];
            }
            // Modifikasi Soal 1: Menerima empat argumen
            if ($jml === 4) {
                return $argumen[0] + $argumen[1] + $argumen[2] + $argumen[3];
            }
        }
        throw new BadMethodCallException("Method atau jumlah argumen tidak valid.");
    }
}

echo "==============================================================================" . PHP_EOL;
echo "  LATIHAN MANDIRI 1: KALKULATOR 4 ARGUMEN & ANALISIS EXCEPTION                " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

$kalkulator = new KalkulatorLatihan();

// 1. Uji 2, 3, dan 4 argumen
echo "1. Uji Operasi Tambah 2 Argumen (10, 20)           = " . $kalkulator->tambah(10, 20) . PHP_EOL;
echo "2. Uji Operasi Tambah 3 Argumen (10, 20, 30)       = " . $kalkulator->tambah(10, 20, 30) . PHP_EOL;
echo "3. Uji Operasi Tambah 4 Argumen (10, 20, 30, 40)   = " . $kalkulator->tambah(10, 20, 30, 40) . PHP_EOL . PHP_EOL;

// 2. Soal 2: Eksekusi tambah(10)
echo "4. Eksekusi tambah(10) dengan 1 Argumen Tunggal:" . PHP_EOL;
try {
    $kalkulator->tambah(10);
} catch (BadMethodCallException $e) {
    echo "   [EXCEPTION TERTANGKAP]: " . $e->getMessage() . PHP_EOL . PHP_EOL;
    echo "   Penjelasan Ilmiah:" . PHP_EOL;
    echo "   Exception muncul karena pada blok pengkondisian __call(), jumlah argumen yang" . PHP_EOL;
    echo "   didukung secara eksplisit hanyalah 2, 3, atau 4 (count(\$argumen) === 2|3|4)." . PHP_EOL;
    echo "   Ketika pemanggil mengirimkan hanya 1 argumen, seluruh kondisi bernilai FALSE," . PHP_EOL;
    echo "   sehingga alur eksekusi langsung jatuh ke baris terakhir dan melemparkan" . PHP_EOL;
    echo "   BadMethodCallException sebagai bentuk pengamanan sistem (fail-fast principle)." . PHP_EOL;
}
echo "==============================================================================" . PHP_EOL;
