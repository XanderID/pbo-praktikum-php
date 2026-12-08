<?php
// Portal utama repositori praktikum Pemrograman Berorientasi Objek PHP
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/libs/bootstrap.php';

// Daftar modul pertemuan praktikum yang telah diselesaikan
$daftarPertemuan = [
    [
        "nomor" => "02",
        "judul" => "Pengenalan Tools & Sintaks Dasar PHP",
        "path" => "pertemuan-02/",
        "status" => "Tersedia",
        "deskripsi" => "Penyiapan web server lokal (XAMPP/Apache), variabel, tipe data, percabangan if/else, perulangan for/foreach, function modular, uji debugging, dan aplikasi tugas mandiri billing servis kendaraan.",
        "jumlah_file" => "8 Berkas Program"
    ],
    [
        "nomor" => "04",
        "judul" => "Constructor, Destructor, & Overloading",
        "path" => "pertemuan-04/",
        "status" => "Tersedia",
        "deskripsi" => "Siklus hidup objek PHP 8+, inisialisasi constructor property promotion, pembersihan memori destructor, property/method overloading dengan magic methods (__get, __set, __isset, __unset, __call), dan studi kasus CRUD Mahasiswa berbasis OOP.",
        "jumlah_file" => "9 Berkas Program"
    ],
    [
        "nomor" => "05",
        "judul" => "Enkapsulasi (Encapsulation)",
        "path" => "pertemuan-05/",
        "status" => "Tersedia",
        "deskripsi" => "Perlindungan state objek via visibility private, getter dan setter dengan validasi defensif terpusat, immutability identitas (NIM read-only), enkapsulasi perilaku transaksional (Rekening), dan refactoring CRUD Mahasiswa.",
        "jumlah_file" => "11 Berkas Program"
    ],
    [
        "nomor" => "06",
        "judul" => "Inheritance (Pewarisan Class)",
        "path" => "pertemuan-06/",
        "status" => "Tersedia",
        "deskripsi" => "Arsitektur parent abstract class Mahasiswa dengan child class MahasiswaReguler dan MahasiswaBeasiswa, constructor chaining parent::__construct(), method overriding hitungBiaya(), trait, dan CRUD polimorfis.",
        "jumlah_file" => "14 Berkas Program"
    ],
    [
        "nomor" => "08",
        "judul" => "Overloading & Overriding dalam PHP",
        "path" => "pertemuan-08/",
        "status" => "Tersedia",
        "deskripsi" => "Perbedaan konseptual Java/C++ vs PHP, variadic parameter (...), overloading dinamis via magic method __call() pada StudentPresenter, runtime subtype polymorphism, subclass RegularStudent, ScholarshipStudent, dan InternationalStudent.",
        "jumlah_file" => "16 Berkas Program"
    ],
    [
        "nomor" => "10",
        "judul" => "Final and Friend dalam PHP",
        "path" => "pertemuan-10/",
        "status" => "Tersedia",
        "deskripsi" => "Pembatasan pewarisan & overriding via Final Class dan Final Method, sinergi final dengan polymorphism, proteksi akses private, alternatif Friend melalui public getter, integrasi UKT mahasiswa, serta CRUD polimorfis Data Pegawai.",
        "jumlah_file" => "16 Berkas Program"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum PBO PHP - Portal Laboratorium</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-5xl mx-auto space-y-8">
        
        <!-- Header Banner -->
        <header class="bg-blue-900 text-white rounded-2xl p-6 md:p-10 shadow-lg space-y-4">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <span class="bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                    Laboratorium Pemrograman Berorientasi Objek
                </span>
                <span class="text-xs text-blue-200">
                    PHP Version: <?php echo $phpVersion; ?>
                </span>
            </div>

            <div class="space-y-1">
                <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">Portal Praktikum PBO PHP</h1>
                <p class="text-blue-200 text-sm md:text-base">
                    Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi
                </p>
            </div>

            <div class="pt-4 border-t border-blue-800 flex flex-wrap gap-4 text-xs md:text-sm text-blue-200">
                <span><strong>Nama:</strong> <?php echo $namaMahasiswa; ?></span>
                <span><strong>NIM:</strong> <?php echo $nimMahasiswa; ?></span>
                <span><strong>Kelas:</strong> <?php echo $kelasMahasiswa; ?></span>
                <span><strong>Dosen:</strong> <?php echo $dosenPengampu; ?></span>
            </div>
        </header>

        <!-- Daftar Pertemuan -->
        <section class="space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Daftar Modul Pertemuan</h2>
                <span class="text-xs text-slate-500 font-medium"><?php echo count($daftarPertemuan); ?> Modul Aktif</span>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <?php foreach ($daftarPertemuan as $item): ?>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6 hover:shadow-md transition">
                        <div class="space-y-2 max-w-3xl">
                            <div class="flex items-center gap-2">
                                <span class="bg-blue-100 text-blue-900 font-bold text-xs px-2.5 py-0.5 rounded-md">
                                    Pertemuan <?php echo $item['nomor']; ?>
                                </span>
                                <span class="bg-emerald-100 text-emerald-800 font-semibold text-xs px-2 py-0.5 rounded-md">
                                    <?php echo $item['status']; ?>
                                </span>
                                <span class="text-xs text-slate-400">
                                    &bull; <?php echo $item['jumlah_file']; ?>
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900"><?php echo htmlspecialchars($item['judul']); ?></h3>
                            <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                                <?php echo htmlspecialchars($item['deskripsi']); ?>
                            </p>
                        </div>
                        <a href="<?php echo htmlspecialchars($item['path']); ?>" 
                           class="shrink-0 bg-blue-800 hover:bg-blue-900 text-white font-bold text-xs md:text-sm py-2.5 px-5 rounded-xl transition shadow-sm">
                            Buka Modul Pertemuan 
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Panduan & Navigasi Cepat -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Dokumentasi Modul</h3>
                <p class="text-xs text-slate-600">
                    Setiap folder pertemuan dilengkapi file README.md tersendiri yang memuat penjelasan teori, capaian praktikum, rincian file, dan pembahasan pertanyaan refleksi.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-semibold">
                    <a href="pertemuan-02/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 02
                    </a>
                    <a href="pertemuan-04/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 04
                    </a>
                    <a href="pertemuan-05/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 05
                    </a>
                    <a href="pertemuan-06/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 06
                    </a>
                    <a href="pertemuan-08/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 08
                    </a>
                    <a href="pertemuan-10/README.md" class="text-blue-700 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded border border-blue-200">
                        README Modul 10
                    </a>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Status Server Lokal</h3>
                <div class="text-xs text-slate-600 space-y-1">
                    <p><strong>Web Server:</strong> <?php echo htmlspecialchars($serverSoftware); ?></p>
                    <p><strong>Runtime:</strong> PHP <?php echo $phpVersion; ?></p>
                    <p><strong>Waktu Server:</strong> <?php echo $waktuAkses; ?></p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
