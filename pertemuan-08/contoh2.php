<?php
declare(strict_types=1);

/**
 * Contoh 2: Variadic Parameter pada PHP (Bukan Overloading Tradisional)
 * 
 * Membuktikan bahwa penggunaan operator variadic (...$numbers) memungkinkan penanganan
 * argumen dinamis, namun secara konseptual HANYA terdapat SATU deklarasi method pada class.
 * 
 * Skenario Pengujian Wajib T01:
 * add(10, 20)        -> 30
 * add(10, 20, 30)    -> 60
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

class Calculator
{
    /**
     * Method add menerima argumen bilangan bulat dalam jumlah berapapun secara variadic.
     */
    public function add(int ...$numbers): int
    {
        return array_sum($numbers);
    }
}

echo "======================================================================" . PHP_EOL;
echo "  CONTOH 2: DEMONSTRASI VARIADIC PARAMETER PADA PHP                   " . PHP_EOL;
echo "======================================================================" . PHP_EOL;

$calc = new Calculator();

$hasil2 = $calc->add(10, 20);
$hasil3 = $calc->add(10, 20, 30);
$hasil5 = $calc->add(1, 2, 3, 4, 5);

echo "Pemanggilan add(10, 20)       : " . $hasil2 . " [Skenario T01]" . PHP_EOL;
echo "Pemanggilan add(10, 20, 30)   : " . $hasil3 . " [Skenario T01]" . PHP_EOL;
echo "Pemanggilan add(1, 2, 3, 4, 5): " . $hasil5 . PHP_EOL;

// Pembuktian melalui Refleksi Kelas
$reflector = new ReflectionClass(Calculator::class);
$methods = $reflector->getMethods();

echo PHP_EOL . "Pemeriksaan Refleksi PHP:" . PHP_EOL;
echo "Jumlah method add() yang terdeklarasi pada class Calculator: " . count($methods) . PHP_EOL;
foreach ($methods as $m) {
    echo "- Method name: " . $m->getName() . " | Is Variadic: " . ($m->getParameters()[0]->isVariadic() ? 'YA' : 'TIDAK') . PHP_EOL;
}
echo "Kesimpulan: Ini membuktikan PHP TIDAK memilih di antara banyak deklarasi method," . PHP_EOL;
echo "melainkan satu method yang menerima argumen array variadic." . PHP_EOL;
echo "======================================================================" . PHP_EOL;
