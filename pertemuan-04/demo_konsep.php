<?php
declare(strict_types=1);

// Script Uji Cepat Demonstrasi Konsep PBO Pertemuan 4
// Mendukung eksekusi via Command Line (CLI) maupun Web Browser
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/Mahasiswa.php';

define('DEMO_LIFECYCLE', true);
$isCli = (php_sapi_name() === 'cli');

if (!$isCli) {
    require_once __DIR__ . '/../libs/bootstrap.php';
}

$hasilLog = [];

// 1. Inisialisasi Objek dengan Constructor
$hasilLog[] = "[FASE 1] Menjalankan Constructor:";
$mhs = new Mahasiswa(
    nim: '2530521082',
    nama: 'Muhamad Mulqi Adiyat Abdilah Ruswandi',
    fakultas: 'Sains dan Teknologi',
    prodi: 'Teknik Informatika',
    asalSekolah: 'SMK Negeri 1 Sukabumi',
    semester: 3,
    hobi: 'Web Engineering',
    agama: 'Islam'
);
$hasilLog[] = "-> Profil Ringkas : " . $mhs->ringkasan();

// 2. Overloading Property
$hasilLog[] = "\n[FASE 2] Menjalankan Property Overloading (__set, __get, __isset, __unset):";
$mhs->ukuranJaket = 'L';
$mhs->minatRiset = 'Kecerdasan Buatan & PBO';
$hasilLog[] = "-> Menulis properti dinamis via __set() : ukuranJaket = 'L', minatRiset = 'Kecerdasan Buatan & PBO'";
$hasilLog[] = "-> Membaca via __get(\$ukuranJaket)       : " . $mhs->ukuranJaket;
$hasilLog[] = "-> Memeriksa via __isset(\$ukuranJaket)    : " . (isset($mhs->ukuranJaket) ? 'Ada (True)' : 'Tidak ada (False)');

unset($mhs->ukuranJaket);
$hasilLog[] = "-> Menghapus via __unset(\$ukuranJaket)    : Berhasil dieksekusi";
$hasilLog[] = "-> Cek ulang setelah __unset()            : " . (isset($mhs->ukuranJaket) ? 'Ada (True)' : 'Telah Terhapus (False)');

// 3. Overloading Method
$hasilLog[] = "\n[FASE 3] Menjalankan Method Overloading (__call):";
$hasilLog[] = "-> Panggil method dinamis \$mhs->profilSingkat() : " . $mhs->profilSingkat();
$hasilLog[] = "-> Panggil method dinamis \$mhs->sapaMahasiswa('Saudara') : " . $mhs->sapaMahasiswa('Saudara');

// 4. Pengujian BadMethodCallException
try {
    $mhs->methodTidakDikenal();
} catch (BadMethodCallException $e) {
    $hasilLog[] = "-> Tangkapan BadMethodCallException: " . $e->getMessage();
}

// 5. Destructor Demonstrasi
$hasilLog[] = "\n[FASE 4] Menjalankan Destructor (__destruct):";
$hasilLog[] = "-> Menjalankan unset(\$mhs)...";
unset($mhs);
$hasilLog[] = "-> Objek Mahasiswa berhasil dilepas dari memori sistem (lihat log error).";

if ($isCli) {
    echo implode("\n", $hasilLog) . "\n";
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Cepat Konsep PBO 4 | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Demo Terpadu Konsep PBO 4"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Live Console Output
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Konsol Uji Konsep Terpadu</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Menjalankan seluruh siklus pengujian Constructor, Property Overloading, Method Overloading, dan Destructor 
                dalam satu rangkaian eksekusi berurutan.
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                <h2 class="text-base font-bold text-slate-900">Output Alur Eksekusi Skrip</h2>
                <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded font-mono">PHP Runtime OK</span>
            </div>
            <div class="bg-slate-100 border border-slate-200 text-slate-800 font-mono text-xs p-4 rounded-xl space-y-1.5 whitespace-pre-wrap leading-relaxed">
<?php echo htmlspecialchars(implode("\n", $hasilLog)); ?>
            </div>
        </div>

        <div class="flex justify-between items-center pt-2">
            <a href="index.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Dashboard CRUD</a>
            <a href="01_constructor.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Buka Rincian Percobaan 4.1
            </a>
        </div>

    </div>
</body>
</html>
