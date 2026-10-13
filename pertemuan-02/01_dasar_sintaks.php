<?php
// Praktik sintaks dasar PHP (Modul Bab 6)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C

// Program pertama menampilkan teks Hello PHP
$greeting = "Hello, PHP!";

// Deklarasi variabel dengan berbagai tipe data dasar PHP
$nama = "Muhamad Mulqi Adiyat Abdilah Ruswandi"; // String
$usia = 20;                                      // Integer
$aktif = true;                                   // Boolean
$ipk = 3.82;                                     // Float
$bahasa = ["PHP", "JavaScript", "Python"];       // Array

// Percabangan kondisi if, elseif, dan else untuk evaluasi nilai
$nilaiUjian = 84;
$kategori = "";

if ($nilaiUjian >= 85) {
    $kategori = "Sangat Baik";
} elseif ($nilaiUjian >= 70) {
    $kategori = "Baik";
} else {
    $kategori = "Perlu Perbaikan";
}

// Perulangan for untuk menghasilkan deret iterasi
$hasilLoop = [];
for ($i = 1; $i <= 5; $i++) {
    $hasilLoop[] = "Iterasi ke-" . $i . ": Alur eksekusi baris berjalan normal.";
}

/**
 * Fungsi untuk menghitung luas persegi panjang
 *
 * @param float $panjang
 * @param float $lebar
 * @return float
 */
function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

$panjangSample = 12.5;
$lebarSample = 6.0;
$luasSample = hitungLuasPersegiPanjang($panjangSample, $lebarSample);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Dasar Sintaks PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans">
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-sm">Kembali ke Beranda</a>

        <div>
            <h1 class="text-2xl font-bold text-slate-900">Praktik 6: Sintaks Dasar PHP</h1>
            <p class="text-sm text-slate-500">Implementasi materi modul 6.1 sampai 6.5</p>
        </div>

        <!-- Program Hello PHP -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">6.1 Program Pertama (Hello PHP)</h2>
            <div class="bg-blue-50 border border-blue-200 text-blue-900 font-mono text-sm p-3.5 rounded-xl font-semibold">
                <?php echo $greeting; ?>
            </div>
        </div>

        <!-- Pengujian Variabel dan Tipe Data -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">6.2 Variabel dan Tipe Data</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600">
                            <th class="p-2.5">Variabel</th>
                            <th class="p-2.5">Nilai</th>
                            <th class="p-2.5">Tipe Data (gettype)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="p-2.5 font-mono text-blue-700">$nama</td>
                            <td class="p-2.5 font-medium"><?php echo $nama; ?></td>
                            <td class="p-2.5"><span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs"><?php echo gettype($nama); ?></span></td>
                        </tr>
                        <tr>
                            <td class="p-2.5 font-mono text-blue-700">$usia</td>
                            <td class="p-2.5 font-medium"><?php echo $usia; ?> Tahun</td>
                            <td class="p-2.5"><span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs"><?php echo gettype($usia); ?></span></td>
                        </tr>
                        <tr>
                            <td class="p-2.5 font-mono text-blue-700">$aktif</td>
                            <td class="p-2.5 font-medium"><?php echo $aktif ? 'True (Aktif)' : 'False'; ?></td>
                            <td class="p-2.5"><span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs"><?php echo gettype($aktif); ?></span></td>
                        </tr>
                        <tr>
                            <td class="p-2.5 font-mono text-blue-700">$ipk</td>
                            <td class="p-2.5 font-medium"><?php echo $ipk; ?></td>
                            <td class="p-2.5"><span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs"><?php echo gettype($ipk); ?></span></td>
                        </tr>
                        <tr>
                            <td class="p-2.5 font-mono text-blue-700">$bahasa</td>
                            <td class="p-2.5 font-medium"><?php echo implode(", ", $bahasa); ?></td>
                            <td class="p-2.5"><span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs"><?php echo gettype($bahasa); ?></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Struktur Percabangan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">6.3 Percabangan (If / Elseif / Else)</h2>
            <p class="text-sm">Nilai yang diuji: <strong><?php echo $nilaiUjian; ?></strong></p>
            <p class="text-sm">Hasil Kategori: <span class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded text-xs"><?php echo $kategori; ?></span></p>
        </div>

        <!-- Struktur Perulangan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">6.4 Perulangan (For Loop)</h2>
            <div class="bg-slate-50 border border-slate-200 text-slate-700 font-mono text-xs p-3.5 rounded-xl space-y-1.5">
                <?php foreach ($hasilLoop as $baris): ?>
                    <div><?php echo htmlspecialchars($baris); ?></div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Implementasi Fungsi -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">6.5 Function Dasar</h2>
            <p class="text-sm">Parameter: Panjang = <?php echo $panjangSample; ?>, Lebar = <?php echo $lebarSample; ?></p>
            <div class="bg-blue-50 text-blue-900 text-sm font-semibold p-3 rounded-lg">
                Luas Persegi Panjang = <?php echo $panjangSample; ?> &times; <?php echo $lebarSample; ?> = <?php echo $luasSample; ?> satuan luas
            </div>
        </div>
    </div>
</body>
</html>
