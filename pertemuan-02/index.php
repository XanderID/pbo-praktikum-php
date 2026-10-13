<?php
// Modul Pertemuan 02 - Pengenalan Tools dan Sintaks Dasar PHP
// Dosen Pengampu: Prajoko, M.Kom - Teknik Informatika UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

// Output teks awal untuk pengujian sintaks dasar PHP
$pesanUtama = "Hello, PHP!";
$subPesan = "Praktikum Pemrograman Berorientasi Objek - Pertemuan 2";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 02 - Pengenalan Tools & PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen p-4 md:p-8">
    <div class="max-w-5xl mx-auto space-y-8">
        
        <!-- Navigasi kembali ke portal utama -->
        <?php renderNavPertemuan('02', 'Pengenalan Tools & Sintaks Dasar PHP'); ?>

        <!-- Header modul praktikum -->
        <header class="bg-blue-900 text-white rounded-2xl p-6 md:p-10 shadow-lg text-center space-y-4">
            <div class="inline-block bg-white/20 border border-white/30 px-4 py-1.5 rounded-full text-sm font-semibold tracking-wide">
                <?php echo $pesanUtama; ?>
            </div>
            <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">Pengenalan Tools & Bahasa PHP</h1>
            <p class="text-blue-200 text-sm md:text-base max-w-2xl mx-auto"><?php echo $subPesan; ?></p>
            
            <div class="pt-4 border-t border-blue-800 flex flex-wrap justify-center gap-4 text-xs md:text-sm text-blue-200">
                <span><strong>Nama:</strong> <?php echo $namaMahasiswa; ?></span>
                <span><strong>NIM:</strong> <?php echo $nimMahasiswa; ?></span>
                <span><strong>Kelas:</strong> <?php echo $kelasMahasiswa; ?></span>
                <span><strong>PHP:</strong> <?php echo $phpVersion; ?></span>
            </div>
        </header>

        <!-- Praktik Dasar dan Sintaks -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-blue-900 border-l-4 border-blue-700 pl-3">Praktik Dasar dan Sintaks</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Modul 6.1 - 6.5</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">Dasar Sintaks PHP</h3>
                        <p class="text-sm text-slate-600 mb-4">Pengenalan variabel, 5 tipe data, struktur kondisi if/else, perulangan for, dan fungsi matematika sederhana.</p>
                    </div>
                    <a href="./01_dasar_sintaks.php" class="inline-block text-center bg-blue-800 hover:bg-blue-900 text-white font-medium text-sm py-2 px-4 rounded-lg transition">Buka File Sintaks</a>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Modul Bab 8</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">Uji Kesalahan Sintaks & Debugging</h3>
                        <p class="text-sm text-slate-600 mb-4">Studi kasus penanganan syntax error, missing semicolon, unclosed brace, dan membaca pesan interpreter PHP.</p>
                    </div>
                    <a href="./02_uji_debugging.php" class="inline-block text-center bg-blue-800 hover:bg-blue-900 text-white font-medium text-sm py-2 px-4 rounded-lg transition">Buka Uji Debugging</a>
                </div>
            </div>
        </section>

        <!-- Latihan Terbimbing -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-blue-900 border-l-4 border-blue-700 pl-3">Latihan Terbimbing</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase">Latihan 1 & 5</span>
                        <h3 class="font-bold text-slate-900 mt-1 mb-2">Biodata Mahasiswa</h3>
                        <p class="text-xs text-slate-600 mb-4">Menampilkan identitas mahasiswa menggunakan variabel PHP dengan tampilan kartu profil rapi.</p>
                    </div>
                    <a href="./biodata.php" class="text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs py-2 px-3 rounded-lg transition">Buka Biodata</a>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase">Latihan 2</span>
                        <h3 class="font-bold text-slate-900 mt-1 mb-2">Kategori Nilai</h3>
                        <p class="text-xs text-slate-600 mb-4">Klasifikasi nilai huruf mutu A sampai E menggunakan percabangan if, elseif, dan else.</p>
                    </div>
                    <a href="./nilai.php" class="text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs py-2 px-3 rounded-lg transition">Buka Nilai</a>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase">Latihan 3</span>
                        <h3 class="font-bold text-slate-900 mt-1 mb-2">Perulangan Angka</h3>
                        <p class="text-xs text-slate-600 mb-4">Menampilkan angka 1 sampai 10 menggunakan for loop beserta klasifikasi ganjil genap.</p>
                    </div>
                    <a href="./perulangan.php" class="text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs py-2 px-3 rounded-lg transition">Buka Perulangan</a>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 uppercase">Latihan 4</span>
                        <h3 class="font-bold text-slate-900 mt-1 mb-2">Fungsi Luas</h3>
                        <p class="text-xs text-slate-600 mb-4">Function modular untuk menghitung luas dan keliling persegi panjang dengan return value.</p>
                    </div>
                    <a href="./fungsi.php" class="text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs py-2 px-3 rounded-lg transition">Buka Fungsi</a>
                </div>
            </div>
        </section>

        <!-- Tugas Praktikum Mandiri -->
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-blue-900 border-l-4 border-blue-700 pl-3">Tugas Praktikum Mandiri (Bab 9)</h2>
            <div class="bg-white p-6 md:p-8 rounded-2xl border-2 border-emerald-500 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wide bg-emerald-50 px-2.5 py-1 rounded-md">Tugas Akhir Modul 2</span>
                    <h3 class="text-xl font-extrabold text-slate-900">Sistem Estimasi Billing Servis Kendaraan (AutoTech Pro)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Aplikasi komputasi servis otomotif terpadu. Memenuhi seluruh kriteria tugas modul: minimal 4 tipe data berbeda, struktur percabangan skema diskon dan garansi, perulangan checklist inspeksi dan proyeksi servis berkala, serta function mandiri kalkulasi finansial.
                    </p>
                </div>
                <a href="./tugas_kalkulator_servis.php" class="shrink-0 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-3 px-6 rounded-xl transition shadow">
                    Buka Aplikasi Tugas
                </a>
            </div>
        </section>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
