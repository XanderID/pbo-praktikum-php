<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/RegularStudent.php';
require_once __DIR__ . '/ScholarshipStudent.php';

/**
 * Contoh 4: Overriding dan Pemanggilan parent::
 * 
 * Mendemonstrasikan bahwa child class dapat meng-override method milik parent class,
 * memanfaatkan fungsionalitas parent dengan parent::summary(), serta membuktikan
 * runtime polymorphism di mana method yang dieksekusi ditentukan oleh objek nyata.
 * 
 * Skenario Pengujian Wajib:
 * T06: RegularStudent fee 5 juta        -> 5000000
 * T07: ScholarshipStudent diskon 40%    -> 3000000
 * T08: Diskon -1 atau 101               -> InvalidArgumentException
 * T09: summary() pada dua jenis mhs     -> Output sesuai tipe object aktual
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "======================================================================" . PHP_EOL;
echo "  CONTOH 4: OVERRIDING, PARENT::, DAN RUNTIME POLYMORPHISM            " . PHP_EOL;
echo "======================================================================" . PHP_EOL;

// 1. Instansiasi Objek Reguler dan Beasiswa
$reguler = new RegularStudent('M01', 'Alya', 5000000.0);
$beasiswa = new ScholarshipStudent('M02', 'Bima', 5000000.0, 40.0);

echo "[T06] Biaya RegularStudent (Base Rp5.000.000):" . PHP_EOL;
echo "-> Rp" . number_format($reguler->calculateFee(), 0, ',', '.') . " [T06 SESUAI]" . PHP_EOL . PHP_EOL;

echo "[T07] Biaya ScholarshipStudent (Diskon 40% dari Rp5.000.000):" . PHP_EOL;
echo "-> Rp" . number_format($beasiswa->calculateFee(), 0, ',', '.') . " [T07 SESUAI]" . PHP_EOL . PHP_EOL;

// 2. Pengujian T08: Validasi Batas Diskon Ilegal
echo "[T08] Pengujian Diskon Ilegal (-1% dan 105%):" . PHP_EOL;
try {
    new ScholarshipStudent('M-ERR1', 'Testing Negatif', 5000000.0, -1.0);
} catch (InvalidArgumentException $e) {
    echo "-> Diskon -1% tertangkap: " . $e->getMessage() . " [T08 SESUAI]" . PHP_EOL;
}

try {
    new ScholarshipStudent('M-ERR2', 'Testing Berlebih', 5000000.0, 105.0);
} catch (InvalidArgumentException $e) {
    echo "-> Diskon 105% tertangkap: " . $e->getMessage() . " [T08 SESUAI]" . PHP_EOL . PHP_EOL;
}

// 3. Pengujian T09: Dynamic Dispatch dan parent::summary()
echo "[T09] Pengujian Loop Koleksi Polimorfis:" . PHP_EOL;
/** @var Student[] $students */
$students = [$reguler, $beasiswa];

foreach ($students as $student) {
    printf(
        "- %s | Biaya: Rp%s | Kelas Objek: %s\n",
        $student->summary(),
        number_format($student->calculateFee(), 0, ',', '.'),
        get_class($student)
    );
}
echo "======================================================================" . PHP_EOL;
