<?php
// Latihan 1 dan 5: Biodata mahasiswa menggunakan variabel PHP
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

// Data diri mahasiswa disimpan dalam variabel PHP
$namaLengkap = "Muhamad Mulqi Adiyat Abdilah Ruswandi";
$nimMahasiswa = "2530521082";
$kelas = "Teknik Informatika 3C";
$programStudi = "Teknik Informatika";
$fakultas = "Sains dan Teknologi";
$perguruanTinggi = "Universitas Muhammadiyah Sukabumi";
$semesterAktif = 3;
$statusAkademik = "Mahasiswa Aktif";
$emailKampus = "muhamadmulqiaar@ummi.ac.id";
$keahlianFokus = ["Pemrograman Berorientasi Objek", "Pengembangan Web", "Algoritma & Basis Data"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Mahasiswa - Muhamad Mulqi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
        
        <!-- Header Kartu -->
        <div class="bg-blue-900 text-white p-6 text-center space-y-3">
            <div class="w-16 h-16 bg-white/20 border-2 border-white/50 rounded-full flex items-center justify-center text-2xl font-bold mx-auto">
                M
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight"><?php echo htmlspecialchars($namaLengkap); ?></h1>
                <p class="text-blue-200 text-xs mt-0.5"><?php echo htmlspecialchars($perguruanTinggi); ?></p>
            </div>
            <span class="inline-block bg-emerald-500 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                <?php echo htmlspecialchars($statusAkademik); ?>
            </span>
        </div>

        <!-- Detail Biodata -->
        <div class="p-6 space-y-4">
            <div class="divide-y divide-slate-100 text-sm">
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">NIM</span>
                    <span class="font-bold text-slate-900"><?php echo htmlspecialchars($nimMahasiswa); ?></span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Program Studi</span>
                    <span class="font-semibold text-slate-900"><?php echo htmlspecialchars($programStudi); ?></span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Fakultas</span>
                    <span class="font-semibold text-slate-900"><?php echo htmlspecialchars($fakultas); ?></span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Kelas</span>
                    <span class="font-semibold text-slate-900"><?php echo htmlspecialchars($kelas); ?></span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Semester</span>
                    <span class="font-semibold text-slate-900">Semester <?php echo (int)$semesterAktif; ?></span>
                </div>
                <div class="py-2.5 flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Email Kampus</span>
                    <span class="font-semibold text-blue-700"><?php echo htmlspecialchars($emailKampus); ?></span>
                </div>
            </div>

            <!-- Keahlian -->
            <div class="pt-2 border-t border-slate-100">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Fokus Pembelajaran:</h2>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($keahlianFokus as $bidang): ?>
                        <span class="bg-blue-50 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-md border border-blue-100">
                            <?php echo htmlspecialchars($bidang); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Footer Kartu -->
        <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex justify-between items-center text-xs">
            <a href="index.php" class="text-blue-700 hover:text-blue-900 font-bold">Kembali ke Beranda</a>
            <span class="text-slate-400">PBO Pertemuan 2</span>
        </div>
    </div>
</body>
</html>
