<?php
// Latihan 2: Penentuan kategori dan huruf mutu nilai mahasiswa
// Struktur kondisi bertingkat menggunakan if, elseif, dan else

// Ambil input nilai dari parameter URL atau gunakan nilai default 82.5
$nilaiAngka = isset($_GET['nilai']) ? (float)$_GET['nilai'] : 82.5;

// Klasifikasi huruf mutu berdasarkan rentang nilai akademis
if ($nilaiAngka >= 85) {
    $hurufMutu = "A";
    $kategori = "Sangat Baik";
    $keterangan = "Lulus dengan Prestasi Sangat Memuaskan";
    $warnaTheme = "bg-emerald-600";
    $bobot = 4.0;
} elseif ($nilaiAngka >= 75) {
    $hurufMutu = "B";
    $kategori = "Baik";
    $keterangan = "Lulus dengan Capaian Baik";
    $warnaTheme = "bg-blue-600";
    $bobot = 3.0;
} elseif ($nilaiAngka >= 60) {
    $hurufMutu = "C";
    $kategori = "Cukup";
    $keterangan = "Lulus Memenuhi Standar Minimal";
    $warnaTheme = "bg-amber-600";
    $bobot = 2.0;
} elseif ($nilaiAngka >= 50) {
    $hurufMutu = "D";
    $kategori = "Kurang";
    $keterangan = "Perlu Perbaikan / Remedial";
    $warnaTheme = "bg-orange-600";
    $bobot = 1.0;
} else {
    $hurufMutu = "E";
    $kategori = "Sangat Kurang";
    $keterangan = "Tidak Lulus (Wajib Mengulang)";
    $warnaTheme = "bg-red-600";
    $bobot = 0.0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2: Kategori Nilai</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-xs">Kembali ke Beranda</a>

        <div class="text-center space-y-2">
            <h1 class="text-xl font-bold text-slate-900">Evaluasi Nilai Akademik</h1>
            <p class="text-xs text-slate-500">Nilai yang diuji: <span class="font-bold text-slate-700"><?php echo number_format($nilaiAngka, 1); ?></span></p>
        </div>

        <!-- Lingkaran Nilai Huruf -->
        <div class="flex justify-center">
            <div class="w-24 h-24 <?php echo $warnaTheme; ?> text-white rounded-full flex items-center justify-center text-4xl font-black shadow-md">
                <?php echo $hurufMutu; ?>
            </div>
        </div>

        <div class="text-center space-y-1">
            <h2 class="text-lg font-bold text-slate-800">Kategori: <?php echo $kategori; ?></h2>
            <p class="text-xs text-slate-500"><?php echo $keterangan; ?> (Bobot: <?php echo number_format($bobot, 1); ?>)</p>
        </div>

        <!-- Form Uji Nilai -->
        <form method="GET" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2">
            <label for="nilai" class="block text-xs font-semibold text-slate-600">Uji Nilai Lain (0 - 100):</label>
            <div class="flex gap-2">
                <input type="number" id="nilai" name="nilai" min="0" max="100" step="0.5" value="<?php echo $nilaiAngka; ?>" required
                       class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-1.5 rounded-lg transition shrink-0">
                    Evaluasi
                </button>
            </div>
        </form>

        <!-- Tabel Skala Nilai -->
        <div class="border-t border-slate-100 pt-3">
            <table class="w-full text-xs text-center border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600">
                        <th class="py-1 px-2">Rentang</th>
                        <th class="py-1 px-2">Huruf</th>
                        <th class="py-1 px-2">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <tr><td class="py-1">&ge; 85</td><td class="font-bold">A</td><td>Sangat Baik</td></tr>
                    <tr><td class="py-1">75 - 84</td><td class="font-bold">B</td><td>Baik</td></tr>
                    <tr><td class="py-1">60 - 74</td><td class="font-bold">C</td><td>Cukup</td></tr>
                    <tr><td class="py-1">50 - 59</td><td class="font-bold">D</td><td>Kurang</td></tr>
                    <tr><td class="py-1">&lt; 50</td><td class="font-bold">E</td><td>Sangat Kurang</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
