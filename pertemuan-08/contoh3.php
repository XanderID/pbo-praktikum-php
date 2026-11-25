<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentPresenter.php';

/**
 * Contoh 3: Overloading PHP melalui Magic Method __call()
 * 
 * Menguji perilaku class StudentPresenter dalam menangani pemanggilan method dinamis
 * showData() dengan variasi 1 argumen, 2 argumen, serta penanganan kasus negatif
 * (tanpa argumen atau pemanggilan method yang tidak terdefinisi).
 * 
 * Skenario Pengujian Wajib:
 * T02: showData("Ahmad")               -> Name: Ahmad
 * T03: showData("2026001", "Ahmad")    -> ID: 2026001, Name: Ahmad
 * T04: showData() tanpa argumen        -> InvalidArgumentException
 * T05: Method tidak dikenal presenter  -> BadMethodCallException
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "======================================================================" . PHP_EOL;
echo "  CONTOH 3: OVERLOADING PHP MELALUI MAGIC METHOD __call()             " . PHP_EOL;
echo "======================================================================" . PHP_EOL;

$view = new StudentPresenter();

// Pengujian Positif T02
echo "[T02 Positif] showData('Ahmad'):" . PHP_EOL;
echo "-> " . $view->showData('Ahmad') . PHP_EOL . PHP_EOL;

// Pengujian Positif T03
echo "[T03 Positif] showData('2026001', 'Ahmad'):" . PHP_EOL;
echo "-> " . $view->showData('2026001', 'Ahmad') . PHP_EOL . PHP_EOL;

// Pengujian Negatif T04 (Tanpa Argumen)
echo "[T04 Negatif] showData() tanpa argumen:" . PHP_EOL;
try {
    $view->showData();
} catch (InvalidArgumentException $e) {
    echo "-> Berhasil tertangkap: " . get_class($e) . " - " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// Pengujian Negatif T05 (Method Tidak Dikenal)
echo "[T05 Negatif] renderProfile() method tidak dikenal:" . PHP_EOL;
try {
    $view->renderProfile('Ahmad');
} catch (BadMethodCallException $e) {
    echo "-> Berhasil tertangkap: " . get_class($e) . " - " . $e->getMessage() . PHP_EOL;
}
echo "======================================================================" . PHP_EOL;
