<?php
declare(strict_types=1);

/**
 * Tugas 5 Praktikum 08 (Refleksi & Keputusan Desain):
 * Panduan Kapan Memakai Method Biasa, Overriding, atau Magic Method __call()
 * 
 * Memberikan panduan praktis arsitektur perangkat lunak dalam memilih mekanisme
 * pemanggilan yang paling efisien, aman, dan mudah dirawat.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "==============================================================================" . PHP_EOL;
echo "  TUGAS 5: PANDUAN KEPUTUSAN DESAIN ARSITEKTUR PERANGKAT LUNAK               " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

$matriks = [
    [
        'Kebutuhan / Kasus Penggunaan',
        'Pendekatan Terbaik',
        'Alasan Arsitektural & Trade-off'
    ],
    [
        'Logika bisnis inti, kalkulasi nilai, entitas domain',
        'Method Biasa / Eksplisit',
        'Performa maksimal, verifikasi tipe statis (PHPStan/Psalm), autocompletion IDE 100%, mudah di-debug.'
    ],
    [
        'Spesialisasi perilaku pada hierarki keluarga objek (is-a)',
        'Method Overriding',
        'Mewujudkan subtype polymorphism. Mematuhi kontrak antarmuka parent. Kode konsumen bebas percabangan kondisi.'
    ],
    [
        'Adapter dinamis, Presenter multi-format, Proxy ORM / Active Record',
        'Magic Method __call()',
        'Fleksibilitas tinggi pada lapisan luar (boundary layer/presentation). Menangani pemanggilan variatif tanpa duplikasi.'
    ],
    [
        'Operasi agregasi bilangan berapapun (sum, avg)',
        'Variadic (...$args)',
        'Sintaksis bersih dan ringkas. Tetap aman karena memiliki signature method eksplisit.'
    ]
];

foreach ($matriks as $idx => $baris) {
    if ($idx === 0) {
        printf("%-32s | %-24s | %s\n", $baris[0], $baris[1], $baris[2]);
        echo str_repeat('-', 100) . PHP_EOL;
    } else {
        printf("%-32s | %-24s | %s\n", $baris[0], $baris[1], $baris[2]);
    }
}

echo PHP_EOL . "Peringatan Khusus untuk Magic Method __call():" . PHP_EOL;
echo "Jangan pernah menggunakan __call() untuk logika bisnis inti perbankan, keuangan, atau transaksi" . PHP_EOL;
echo "karena menghilangkan perlindungan statis IDE, menyulitkan pelacakan refactoring otomatis," . PHP_EOL;
echo "dan memiliki overhead runtime interpretasi sekitar 2-3x lipat dibanding direct method dispatch." . PHP_EOL;
echo "==============================================================================" . PHP_EOL;
