<?php
declare(strict_types=1);

// Percobaan A: Constructor dan Nilai Default Objek
// Modul Praktikum PBO Pertemuan 4
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';
require_once __DIR__ . '/Mahasiswa.php';

// Percobaan 1: Objek dengan argumen lengkap
$mhs1 = new Mahasiswa(
    nim: "2530521082",
    nama: "Muhamad Mulqi Adiyat Abdilah Ruswandi",
    fakultas: "Sains dan Teknologi",
    prodi: "Teknik Informatika",
    asalSekolah: "SMK Negeri 1 Sukabumi",
    semester: 3,
    hobi: "Pemrograman Web & Sistem Cerdas",
    agama: "Islam"
);

// Percobaan 2: Objek memanfaatkan nilai default (semester otomatis 1, fakultas otomatis Sains dan Teknologi)
$mhs2 = new Mahasiswa(
    nim: "2530521099",
    nama: "Rian Hidayatulloh",
    prodi: "Teknik Informatika"
);

// Percobaan 3: Pengujian validasi constructor dengan blok penanganan eksepsi
$pesanUjiValidasi = "";
$statusValidasi = false;
try {
    // Mencoba membuat objek dengan semester tidak valid (di luar rentang 1-14)
    $mhsInvalid = new Mahasiswa(
        nim: "2530521000",
        nama: "Percobaan Galat",
        semester: 16
    );
} catch (InvalidArgumentException $e) {
    $pesanUjiValidasi = $e->getMessage();
    $statusValidasi = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Constructor & Nilai Default | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Constructor & Nilai Default"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 4.1: Inisialisasi Objek Modern
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Constructor & Nilai Default Parameter</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Mempelajari mekanisme otomatis pemanggilan method khusus __construct() saat instansiasi objek dengan operator new, 
                penerapan Constructor Property Promotion PHP 8+, dan validasi integritas data awal objek.
            </p>
        </div>

        <!-- Penjelasan Teori Inti -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">Landasan Konsep Constructor</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs text-slate-600">
                <div class="bg-blue-50 border border-blue-200 p-3.5 rounded-xl">
                    <span class="font-bold text-blue-900 block mb-1">1. Instansiasi Otomatis</span>
                    Dijalankan secara otomatis tepat saat objek dibentuk oleh keyword <code>new</code>. Bukan method yang dipanggil manual setelah objek selesai dibuat.
                </div>
                <div class="bg-blue-50 border border-blue-200 p-3.5 rounded-xl">
                    <span class="font-bold text-blue-900 block mb-1">2. Property Promotion</span>
                    PHP 8+ memungkinkan deklarasi visibility (public/private) langsung di parameter constructor, mengeliminasi boilerplate penugasan manual.
                </div>
                <div class="bg-blue-50 border border-blue-200 p-3.5 rounded-xl">
                    <span class="font-bold text-blue-900 block mb-1">3. Nilai Default & Kontrak Tipe</span>
                    Parameter opsional dengan nilai bawaan menjamin objek selalu memiliki state awal yang valid tanpa mewajibkan pengguna mengisi seluruh argumen.
                </div>
            </div>
        </div>

        <!-- Hasil Percobaan 1 & 2 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Objek 1 -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="font-bold text-sm text-slate-900">Objek 1: Parameter Eksplisit Penuh</h3>
                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Lengkap</span>
                </div>
                <p class="text-xs text-slate-500">Semua argumen (NIM, Nama, Fakultas, Prodi, Semester, dll.) diisi secara langsung saat pemanggilan <code>new</code>.</p>
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-1.5 text-xs font-mono">
                    <div><span class="text-slate-400">NIM      :</span> <strong class="text-slate-800"><?php echo htmlspecialchars($mhs1->nim); ?></strong></div>
                    <div><span class="text-slate-400">Nama     :</span> <strong class="text-slate-800"><?php echo htmlspecialchars($mhs1->nama); ?></strong></div>
                    <div><span class="text-slate-400">Fakultas :</span> <span class="text-slate-700"><?php echo htmlspecialchars($mhs1->fakultas); ?></span></div>
                    <div><span class="text-slate-400">Prodi    :</span> <span class="text-slate-700"><?php echo htmlspecialchars($mhs1->prodi); ?></span></div>
                    <div><span class="text-slate-400">Semester :</span> <span class="text-blue-700 font-bold"><?php echo (int)$mhs1->semester; ?></span></div>
                </div>
                <div class="bg-blue-50 border border-blue-200 p-2.5 rounded-lg text-xs text-blue-900">
                    <strong>Ringkasan:</strong> <?php echo htmlspecialchars($mhs1->ringkasan()); ?>
                </div>
            </div>

            <!-- Objek 2 -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="font-bold text-sm text-slate-900">Objek 2: Menggunakan Nilai Default</h3>
                    <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Default Active</span>
                </div>
                <p class="text-xs text-slate-500">Hanya mengisi NIM, Nama, dan Prodi. Fakultas otomatis terisi "Sains dan Teknologi" dan semester bernilai 1.</p>
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-1.5 text-xs font-mono">
                    <div><span class="text-slate-400">NIM      :</span> <strong class="text-slate-800"><?php echo htmlspecialchars($mhs2->nim); ?></strong></div>
                    <div><span class="text-slate-400">Nama     :</span> <strong class="text-slate-800"><?php echo htmlspecialchars($mhs2->nama); ?></strong></div>
                    <div><span class="text-slate-400">Fakultas :</span> <span class="text-slate-700"><?php echo htmlspecialchars($mhs2->fakultas); ?> (Default)</span></div>
                    <div><span class="text-slate-400">Prodi    :</span> <span class="text-slate-700"><?php echo htmlspecialchars($mhs2->prodi); ?></span></div>
                    <div><span class="text-slate-400">Semester :</span> <span class="text-blue-700 font-bold"><?php echo (int)$mhs2->semester; ?> (Default)</span></div>
                </div>
                <div class="bg-blue-50 border border-blue-200 p-2.5 rounded-lg text-xs text-blue-900">
                    <strong>Ringkasan:</strong> <?php echo htmlspecialchars($mhs2->ringkasan()); ?>
                </div>
            </div>

        </div>

        <!-- Percobaan 3: Validasi Integritas Data Awal -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">Percobaan 3: Validasi Integritas & Defensive Constructor</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Konstruktor bertanggung jawab menjaga objek agar tidak berada pada keadaan yang tidak valid (invalid state). 
                Pengujian dilakukan dengan menginstansiasi objek baru dengan nilai <code>semester = 16</code> (batas akademik normal 1 sampai 14).
            </p>
            <div class="bg-emerald-50 border border-emerald-200 p-3.5 rounded-xl space-y-1 text-xs">
                <span class="font-bold text-emerald-800 block">Hasil Tangkapan Eksepsi (Exception Handled):</span>
                <p class="font-mono text-emerald-900"><?php echo htmlspecialchars($pesanUjiValidasi); ?></p>
                <p class="text-slate-600 mt-1">Status: Terbukti bahwa konstruktor berhasil menolak pembentukan objek dengan nilai parameter yang melanggar aturan bisnis akademik.</p>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex justify-between items-center pt-2">
            <a href="index.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Dashboard Utama</a>
            <a href="02_destructor.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Lanjut ke Percobaan Destructor
            </a>
        </div>

    </div>
</body>
</html>
