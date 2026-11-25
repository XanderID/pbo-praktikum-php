<?php
declare(strict_types=1);

/**
 * Tugas 1 Praktikum 08 (Individu):
 * Analisis Mengapa Variadic Parameter PHP Tidak Sama dengan Traditional Method Overloading
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "==============================================================================" . PHP_EOL;
echo "  TUGAS 1: ANALISIS VARIADIC PARAMETER VS TRADITIONAL OVERLOADING            " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

class KalkulatorVariadic
{
    /**
     * SATU-SATUNYA method yang dideklarasikan pada class ini.
     * Menggunakan operator variadic (...$bilangan) untuk menangkap argumen dalam bentuk array.
     */
    public function hitung(int ...$bilangan): int
    {
        return array_sum($bilangan);
    }
}

$k = new KalkulatorVariadic();
echo "1. Demonstrasi Pemanggilan Dinamis:" . PHP_EOL;
echo "   - \$k->hitung(10, 20)             = " . $k->hitung(10, 20) . PHP_EOL;
echo "   - \$k->hitung(10, 20, 30)         = " . $k->hitung(10, 20, 30) . PHP_EOL;
echo "   - \$k->hitung(5, 10, 15, 20, 25)   = " . $k->hitung(5, 10, 15, 20, 25) . PHP_EOL . PHP_EOL;

echo "2. Pembuktian Arsitektural Menggunakan ReflectionClass PHP:" . PHP_EOL;
$ref = new ReflectionClass(KalkulatorVariadic::class);
$methodList = $ref->getMethods();

echo "   - Total method terdaftar di AST / memori: " . count($methodList) . PHP_EOL;
foreach ($methodList as $m) {
    $param = $m->getParameters()[0];
    echo "   - Nama Method : " . $m->getName() . "()" . PHP_EOL;
    echo "   - Nama Parameter : \$" . $param->getName() . PHP_EOL;
    echo "   - Sifat Parameter: " . ($param->isVariadic() ? 'Variadic (Array Collector)' : 'Single') . PHP_EOL;
}

echo PHP_EOL . "3. Kesimpulan Ilmiah Mengapa Keduanya Berbeda:" . PHP_EOL;
echo "   a. Overloading Tradisional (Java/C++):" . PHP_EOL;
echo "      - Terdapat LEBIH DARI SATU blok deklarasi fungsi fisik dengan nama yang sama." . PHP_EOL;
echo "      - Kompilator memilih fungsi target pada fase compile time (static dispatch)." . PHP_EOL;
echo "      - Setiap overload memiliki tipe/jumlah parameter yang kaku dalam bytecode." . PHP_EOL;
echo "   b. Variadic PHP (...):" . PHP_EOL;
echo "      - HANYA ADA SATU deklarasi fungsi pada class." . PHP_EOL;
echo "      - Tidak ada proses overload resolution; interpreter hanya membungkus seluruh argumen" . PHP_EOL;
echo "        yang diberikan pemanggil ke dalam satu variabel array lokal." . PHP_EOL;
echo "      - Oleh karena itu, variadic PHP adalah 'syntactic sugar' pengumpulan argumen dinamis," . PHP_EOL;
echo "        bukan method overloading berbasis signature." . PHP_EOL;
echo "==============================================================================" . PHP_EOL;
