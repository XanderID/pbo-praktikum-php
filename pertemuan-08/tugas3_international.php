<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/RegularStudent.php';
require_once __DIR__ . '/ScholarshipStudent.php';
require_once __DIR__ . '/InternationalStudent.php';
require_once __DIR__ . '/StudentRepository.php';

/**
 * Tugas 3 Praktikum 08 (Kelompok/Pengembangan Ekstensi):
 * Integrasi Class InternationalStudent ke dalam Repositori CRUD Polimorfis
 * 
 * Membuktikan bahwa penambahan subclass baru (InternationalStudent) tidak memerlukan
 * perubahan logika pada StudentRepository (Open/Closed Principle & Liskov Substitution).
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "==============================================================================" . PHP_EOL;
echo "  TUGAS 3: INTEGRASI INTERNATIONALSTUDENT & REPOSITORI POLIMORFIS            " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

// 1. Inisialisasi Repositori
$repo = new StudentRepository([]); // Repositori baru memori bersih

// 2. Registrasi 3 varian mahasiswa polimorfis
$mhs1 = new RegularStudent('M01', 'Alya', 5000000.0);
$mhs2 = new ScholarshipStudent('M02', 'Bima', 5000000.0, 40.0);
$mhs3 = new InternationalStudent('M03', 'Carlos Gomez', 5000000.0, 'Spanyol', 1500000.0, 1.0);
$mhs4 = new InternationalStudent('M04', 'Yuki Tanaka', 5000000.0, 'Jepang', 2000000.0, 1.0);

$repo->save($mhs1);
$repo->save($mhs2);
$repo->save($mhs3);
$repo->save($mhs4);

echo "Total Mahasiswa Tersimpan di Repositori: " . $repo->count() . PHP_EOL . PHP_EOL;

// 3. Demonstrasi Pemrosesan Seragam (Polimorfisme Sejati)
echo "Daftar Rekapitulasi Biaya Kuliah (Dieksekusi Tanpa If/Else Tipe Objek):" . PHP_EOL;
echo str_repeat('-', 78) . PHP_EOL;
printf("%-6s | %-15s | %-15s | %-18s\n", "ID", "Nama Mahasiswa", "Kategori", "Biaya Kuliah (Rp)");
echo str_repeat('-', 78) . PHP_EOL;

foreach ($repo->getAll() as $student) {
    // Repositori dan kode klien HANYA memanggil method abstrak kontrak:
    // $student->calculateFee() dan $student->summary()
    printf(
        "%-6s | %-15s | %-15s | Rp%s\n",
        $student->getId(),
        $student->getName(),
        $student->getCategory(),
        number_format($student->calculateFee(), 0, ',', '.')
    );
}
echo str_repeat('-', 78) . PHP_EOL . PHP_EOL;

echo "Rincian Output summary() Masing-Masing Objek:" . PHP_EOL;
foreach ($repo->getAll() as $student) {
    echo "- " . $student->summary() . PHP_EOL;
}

echo PHP_EOL . "Kesimpulan Tugas 3:" . PHP_EOL;
echo "Class InternationalStudent berhasil diintegrasikan dengan mulus." . PHP_EOL;
echo "Repositori sama sekali tidak perlu mengetahui apakah objek bertipe Reguler, Beasiswa," . PHP_EOL;
echo "ataupun Internasional, karena semuanya merupakan turunan sah dari abstract class Student." . PHP_EOL;
echo "==============================================================================" . PHP_EOL;
