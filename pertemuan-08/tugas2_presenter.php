<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentPresenter.php';

/**
 * Tugas 2 Praktikum 08 (Individu):
 * Modifikasi __call() untuk showData(id, name, major) dengan Validasi 3 String
 * 
 * Menguji class StudentPresenter yang telah dimodifikasi agar mendukung:
 * - showData(name)                   -> Name: [name]
 * - showData(id, name)               -> ID: [id], Name: [name]
 * - showData(id, name, major)        -> ID: [id], Name: [name], Major: [major]
 * Serta menolak pemanggilan non-string, tanpa argumen, >3 argumen, atau method asing.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "==============================================================================" . PHP_EOL;
echo "  TUGAS 2: PENGUJIAN MODIFIKASI PRESENTER SHOWDATA DENGAN 3 STRING           " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

$presenter = new StudentPresenter();

// 1. Kasus Valid 1 Argumen
echo "1. Kasus Valid 1 Argumen [Nama]:" . PHP_EOL;
echo "   Output: " . $presenter->showData('Ahmad Dahlan') . PHP_EOL . PHP_EOL;

// 2. Kasus Valid 2 Argumen [ID, Nama]
echo "2. Kasus Valid 2 Argumen [ID, Nama]:" . PHP_EOL;
echo "   Output: " . $presenter->showData('2530521082', 'Muhamad Mulqi') . PHP_EOL . PHP_EOL;

// 3. Kasus Valid 3 Argumen [ID, Nama, Program Studi] (Spesifikasi Tugas 2)
echo "3. Kasus Valid 3 Argumen [ID, Nama, Major] (Spesifikasi Utama Tugas 2):" . PHP_EOL;
echo "   Output: " . $presenter->showData('2530521082', 'Muhamad Mulqi', 'Teknik Informatika') . PHP_EOL . PHP_EOL;

// 4. Kasus Ilegal: Tanpa Argumen (0 parameter)
echo "4. Kasus Ilegal: Tanpa Argumen:" . PHP_EOL;
try {
    $presenter->showData();
} catch (InvalidArgumentException $e) {
    echo "   [BERHASIL DITOLAK] " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// 5. Kasus Ilegal: Lebih dari 3 Argumen (4 parameter)
echo "5. Kasus Ilegal: 4 Argumen:" . PHP_EOL;
try {
    $presenter->showData('ID01', 'Budi', 'Informatika', 'Semester 3');
} catch (InvalidArgumentException $e) {
    echo "   [BERHASIL DITOLAK] " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// 6. Kasus Ilegal: Tipe Data Non-String (Integer dimasukkan)
echo "6. Kasus Ilegal: Parameter Bukan String (Angka Integer):" . PHP_EOL;
try {
    // @phpstan-ignore-next-line
    $presenter->showData('2530521082', 12345, 'Informatika');
} catch (InvalidArgumentException $e) {
    echo "   [BERHASIL DITOLAK] " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// 7. Kasus Ilegal: Method Tidak Dikenal
echo "7. Kasus Ilegal: Pemanggilan Method Asing 'cetakTranskrip()':" . PHP_EOL;
try {
    $presenter->cetakTranskrip('2530521082');
} catch (BadMethodCallException $e) {
    echo "   [BERHASIL DITOLAK] " . $e->getMessage() . PHP_EOL;
}
echo "==============================================================================" . PHP_EOL;
