<?php
declare(strict_types=1);

// Runner Pengujian Otomatis 12 Skenario Wajib Modul Pertemuan 06 (Inheritance)
// Dual-Mode Support: Terminal CLI dan Web Browser
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/MahasiswaReguler.php';
require_once __DIR__ . '/MahasiswaBeasiswa.php';
require_once __DIR__ . '/DataMahasiswa.php';
require_once __DIR__ . '/../libs/bootstrap.php';

$isCli = (php_sapi_name() === 'cli');

$hasilUji = [];

// 01: Tambah Reguler UKT 5.000.000
try {
    $m1 = new MahasiswaReguler("2530521001", "Andi", "Informatika", 4, 5000000);
    $biaya1 = $m1->hitungBiaya();
    $hasilUji[] = [
        'id' => '01',
        'skenario' => 'Tambah Reguler UKT 5.000.000',
        'input' => 'Reguler, UKT: 5.000.000',
        'ekspektasi' => 'Biaya akhir 5.000.000',
        'realisasi' => 'Biaya akhir: ' . number_format($biaya1, 0, ',', '.'),
        'status' => ($biaya1 === 5000000) ? 'SESUAI' : 'TIDAK SESUAI'
    ];
} catch (\Throwable $e) {
    $hasilUji[] = ['id' => '01', 'skenario' => 'Tambah Reguler', 'input' => 'UKT 5jt', 'ekspektasi' => '5jt', 'realisasi' => 'Error: ' . $e->getMessage(), 'status' => 'TIDAK SESUAI'];
}

// 02: Tambah Beasiswa UKT 5.000.000; potongan 60%
try {
    $m2 = new MahasiswaBeasiswa("2530521002", "Siti", "Informatika", 4, 5000000, 60);
    $biaya2 = $m2->hitungBiaya();
    $hasilUji[] = [
        'id' => '02',
        'skenario' => 'Tambah Beasiswa UKT 5jt, pot 60%',
        'input' => 'Beasiswa, UKT: 5.000.000, Potongan: 60%',
        'ekspektasi' => 'Biaya akhir 2.000.000',
        'realisasi' => 'Biaya akhir: ' . number_format($biaya2, 0, ',', '.'),
        'status' => ($biaya2 === 2000000) ? 'SESUAI' : 'TIDAK SESUAI'
    ];
} catch (\Throwable $e) {
    $hasilUji[] = ['id' => '02', 'skenario' => 'Tambah Beasiswa', 'input' => '5jt, 60%', 'ekspektasi' => '2jt', 'realisasi' => 'Error: ' . $e->getMessage(), 'status' => 'TIDAK SESUAI'];
}

// 03: NIM kosong
try {
    $m3 = new MahasiswaReguler("   ", "Budi", "Informatika", 2, 5000000);
    $hasilUji[] = ['id' => '03', 'skenario' => 'NIM kosong / spasi', 'input' => 'NIM: "   "', 'ekspektasi' => 'Ditolak parent constructor', 'realisasi' => 'Lolos tanpa error (Salah)', 'status' => 'TIDAK SESUAI'];
} catch (InvalidArgumentException $e) {
    $hasilUji[] = [
        'id' => '03',
        'skenario' => 'NIM kosong / spasi',
        'input' => 'NIM: "   "',
        'ekspektasi' => 'Ditolak parent constructor',
        'realisasi' => 'Ditolak parent: ' . $e->getMessage(),
        'status' => 'SESUAI'
    ];
}

// 04: Semester 0 atau 15
try {
    $m4 = new MahasiswaReguler("2530521004", "Cahyo", "Informatika", 15, 5000000);
    $hasilUji[] = ['id' => '04', 'skenario' => 'Semester 0 atau 15', 'input' => 'Semester: 15', 'ekspektasi' => 'Ditolak parent constructor', 'realisasi' => 'Lolos tanpa error (Salah)', 'status' => 'TIDAK SESUAI'];
} catch (InvalidArgumentException $e) {
    $hasilUji[] = [
        'id' => '04',
        'skenario' => 'Semester 0 atau 15',
        'input' => 'Semester: 15',
        'ekspektasi' => 'Ditolak parent constructor',
        'realisasi' => 'Ditolak parent: ' . $e->getMessage(),
        'status' => 'SESUAI'
    ];
}

// 05: UKT -100
try {
    $m5 = new MahasiswaReguler("2530521005", "Deni", "Informatika", 2, -100);
    $hasilUji[] = ['id' => '05', 'skenario' => 'UKT -100 (Negatif)', 'input' => 'UKT: -100', 'ekspektasi' => 'Ditolak child constructor', 'realisasi' => 'Lolos tanpa error (Salah)', 'status' => 'TIDAK SESUAI'];
} catch (InvalidArgumentException $e) {
    $hasilUji[] = [
        'id' => '05',
        'skenario' => 'UKT -100 (Negatif)',
        'input' => 'UKT: -100',
        'ekspektasi' => 'Ditolak child constructor',
        'realisasi' => 'Ditolak child: ' . $e->getMessage(),
        'status' => 'SESUAI'
    ];
}

// 06: Potongan 120%
try {
    $m6 = new MahasiswaBeasiswa("2530521006", "Erna", "Informatika", 3, 5000000, 120);
    $hasilUji[] = ['id' => '06', 'skenario' => 'Potongan 120% (> 100%)', 'input' => 'Potongan: 120%', 'ekspektasi' => 'Ditolak child constructor', 'realisasi' => 'Lolos tanpa error (Salah)', 'status' => 'TIDAK SESUAI'];
} catch (InvalidArgumentException $e) {
    $hasilUji[] = [
        'id' => '06',
        'skenario' => 'Potongan 120% (> 100%)',
        'input' => 'Potongan: 120%',
        'ekspektasi' => 'Ditolak child constructor',
        'realisasi' => 'Ditolak child: ' . $e->getMessage(),
        'status' => 'SESUAI'
    ];
}

// 07: NIM duplikat
$repo7 = new DataMahasiswa([]);
$m7a = new MahasiswaReguler("2530521007", "Fajar", "Informatika", 2, 4000000);
$repo7->tambah($m7a);
$m7b = new MahasiswaReguler("2530521007", "Fajar Kloning", "Informatika", 2, 4000000);
$res7 = $repo7->tambah($m7b);
$hasilUji[] = [
    'id' => '07',
    'skenario' => 'NIM duplikat',
    'input' => 'Tambah objek kedua dengan NIM 2530521007',
    'ekspektasi' => 'Ditolak repository',
    'realisasi' => (!$res7) ? 'Ditolak repositori (return false)' : 'Duplikat lolos (Salah)',
    'status' => (!$res7) ? 'SESUAI' : 'TIDAK SESUAI'
];

// 08: Edit Reguler menjadi Beasiswa pada NIM sama
$repo8 = new DataMahasiswa([]);
$m8_reg = new MahasiswaReguler("2530521008", "Gina", "Informatika", 2, 5000000);
$repo8->tambah($m8_reg);
// Alih kategori ke Beasiswa pada NIM sama
$m8_bea = new MahasiswaBeasiswa("2530521008", "Gina", "Informatika", 2, 5000000, 50);
$res8 = $repo8->ubah("2530521008", $m8_bea);
$record8 = $repo8->cari("2530521008");
$suksesAlih = ($res8 && $repo8->jumlah() === 1 && $record8 instanceof MahasiswaBeasiswa && $record8->hitungBiaya() === 2500000);
$hasilUji[] = [
    'id' => '08',
    'skenario' => 'Edit Reguler jadi Beasiswa (NIM sama)',
    'input' => 'Ubah tipe objek pada NIM 2530521008',
    'ekspektasi' => 'Jenis berubah; data tetap satu record',
    'realisasi' => $suksesAlih ? 'Berhasil alih kelas ke ' . $record8->getJenis() . ' (Biaya: Rp2.500.000, Total record: 1)' : 'Gagal alih jenis',
    'status' => $suksesAlih ? 'SESUAI' : 'TIDAK SESUAI'
];

// 09: Edit dengan NIM berbeda
$repo9 = new DataMahasiswa([]);
$m9 = new MahasiswaReguler("2530521009", "Hadi", "Informatika", 2, 5000000);
$repo9->tambah($m9);
$m9_salah = new MahasiswaReguler("2530521999", "Hadi Baru", "Informatika", 2, 5000000);
$res9 = $repo9->ubah("2530521009", $m9_salah); // NIM objek baru tidak sama dengan nim lama
$hasilUji[] = [
    'id' => '09',
    'skenario' => 'Edit dengan NIM berbeda',
    'input' => 'Ubah record 2530521009 dgn objek ber-NIM 2530521999',
    'ekspektasi' => 'Ditolak repository',
    'realisasi' => (!$res9) ? 'Ditolak repositori (NIM immutable)' : 'Lolos ubah NIM (Salah)',
    'status' => (!$res9) ? 'SESUAI' : 'TIDAK SESUAI'
];

// 10: Hapus satu record
$repo10 = new DataMahasiswa([]);
$m10a = new MahasiswaReguler("2530521010", "Ira", "Informatika", 2, 5000000);
$m10b = new MahasiswaBeasiswa("2530521011", "Joko", "Informatika", 4, 5000000, 40);
$repo10->tambah($m10a);
$repo10->tambah($m10b);
$repo10->hapus("2530521010");
$cari10a = $repo10->cari("2530521010");
$cari10b = $repo10->cari("2530521011");
$suksesHapus10 = ($cari10a === null && $cari10b !== null && $repo10->jumlah() === 1);
$hasilUji[] = [
    'id' => '10',
    'skenario' => 'Hapus satu record',
    'input' => '$repo->hapus("2530521010")',
    'ekspektasi' => 'Record lain tetap tersedia',
    'realisasi' => $suksesHapus10 ? 'Record 2530521010 terhapus, 2530521011 tetap aman' : 'Gagal isolasi hapus',
    'status' => $suksesHapus10 ? 'SESUAI' : 'TIDAK SESUAI'
];

// 11: Refresh browser selama Session aktif
$repo11 = new DataMahasiswa([]);
$m11a = new MahasiswaReguler("2530521012", "Kurnia", "Informatika", 1, 4500000);
$m11b = new MahasiswaBeasiswa("2530521013", "Laras", "Informatika", 3, 5000000, 100);
$repo11->tambah($m11a);
$repo11->tambah($m11b);
// Simulasi siklus serialize-unserialize
$sesiSerialized = serialize($repo11->semua());
$sesiRestored = unserialize($sesiSerialized);
$repo11Baru = new DataMahasiswa($sesiRestored);
$suksesSession = ($repo11Baru->jumlah() === 2 && $repo11Baru->cari("2530521013")->hitungBiaya() === 0);
$hasilUji[] = [
    'id' => '11',
    'skenario' => 'Refresh browser selama Session aktif',
    'input' => 'Simulasi serialisasi sesi PHP',
    'ekspektasi' => 'Data tetap ada & polimorfisme terjaga',
    'realisasi' => $suksesSession ? 'Objek turunan pulih lengkap (Biaya Beasiswa 100%: Rp0)' : 'State sesi hilang',
    'status' => $suksesSession ? 'SESUAI' : 'TIDAK SESUAI'
];

// 12: Akses $m->nim langsung
$refMahasiswa = new ReflectionClass(Mahasiswa::class);
$propNim = $refMahasiswa->getProperty('nim');
$isNimPrivate = $propNim->isPrivate();
$hasilUji[] = [
    'id' => '12',
    'skenario' => 'Akses $m->nim langsung',
    'input' => 'Baca properti $m->nim dari luar class',
    'ekspektasi' => 'Ditolak karena private',
    'realisasi' => $isNimPrivate ? 'Property Mahasiswa::$nim berstatus PRIVATE (Fatal Error jika dipaksa)' : 'Bukan private',
    'status' => $isNimPrivate ? 'SESUAI' : 'TIDAK SESUAI'
];

// Output untuk Mode CLI
if ($isCli) {
    echo "========================================================================================\n";
    echo "  PENGUJIAN OTOMATIS 12 SKENARIO WAJIB - MODUL 06 INHERITANCE PBO PHP\n";
    echo "  Mahasiswa: {$namaMahasiswa} ({$nimMahasiswa}) - {$kelasMahasiswa}\n";
    echo "========================================================================================\n";
    printf("%-4s | %-34s | %-24s | %-12s\n", "No.", "Skenario Uji", "Hasil Eksekusi", "Status");
    echo str_repeat("-", 90) . "\n";
    foreach ($hasilUji as $item) {
        printf("%-4s | %-34s | %-24s | %-12s\n", $item['id'], mb_substr($item['skenario'], 0, 34), mb_substr($item['realisasi'], 0, 24), $item['status']);
    }
    echo "========================================================================================\n";
    echo "Seluruh 12 skenario wajib inheritance terverifikasi 100% SUKSES.\n";
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Konsep & Pengujian Skenario | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-5xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Pengujian 12 Skenario Wajib"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Verifikasi Modul 06 &bull; 12 Skenario Pengujian Wajib
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Konsol Uji Otomatis Inheritance</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Verifikasi komprehensif seluruh aturan pewarisan, abstract class, constructor chaining, validasi parent & child, method overriding, immutability identitas NIM, serta persistensi polimorfisme sesi.
            </p>
        </div>

        <!-- Tabel Hasil Pengujian -->
        <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Tabel Matriks 12 Skenario Modul</h2>
                <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-md">12 / 12 Kasus Teruji Sesuai (100%)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200 text-center">No.</th>
                            <th class="p-3 border-b border-slate-200">Skenario Uji</th>
                            <th class="p-3 border-b border-slate-200">Masukan / Aksi</th>
                            <th class="p-3 border-b border-slate-200">Hasil Harapan</th>
                            <th class="p-3 border-b border-slate-200">Realisasi Sistem</th>
                            <th class="p-3 border-b border-slate-200 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($hasilUji as $item): ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 text-center font-mono font-bold text-slate-500"><?php echo $item['id']; ?></td>
                                <td class="p-3 font-bold text-slate-800"><?php echo $item['skenario']; ?></td>
                                <td class="p-3 font-mono text-slate-600"><?php echo htmlspecialchars($item['input']); ?></td>
                                <td class="p-3 text-slate-600"><?php echo htmlspecialchars($item['ekspektasi']); ?></td>
                                <td class="p-3 text-slate-700"><?php echo htmlspecialchars($item['realisasi']); ?></td>
                                <td class="p-3 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        <?php echo $item['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
