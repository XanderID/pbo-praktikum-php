<?php
// Latihan 4: Implementasi fungsi buatan sendiri (user-defined function)
// Fungsi berparameter dengan pengembalian nilai (return value)

/**
 * Menghitung luas persegi panjang
 *
 * @param float $panjang
 * @param float $lebar
 * @return float
 */
function hitungLuasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

/**
 * Menghitung keliling persegi panjang
 *
 * @param float $panjang
 * @param float $lebar
 * @return float
 */
function hitungKelilingPersegiPanjang($panjang, $lebar) {
    return 2 * ($panjang + $lebar);
}

// Ambil input nilai dari parameter URL atau gunakan nilai default
$panjangInput = isset($_GET['panjang']) ? (float)$_GET['panjang'] : 14.0;
$lebarInput   = isset($_GET['lebar']) ? (float)$_GET['lebar'] : 7.5;

$luasHasil = hitungLuasPersegiPanjang($panjangInput, $lebarInput);
$kelilingHasil = hitungKelilingPersegiPanjang($panjangInput, $lebarInput);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 4: Function Luas Persegi Panjang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-xs">Kembali ke Beranda</a>

        <div>
            <h1 class="text-xl font-bold text-slate-900">Function Luas Persegi Panjang</h1>
            <p class="text-xs text-slate-500">Implementasi fungsi matematika terpisah dengan parameter dan return value</p>
        </div>

        <!-- Box Hasil -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center space-y-1">
            <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider">Hasil Luas Persegi Panjang</span>
            <div class="text-3xl font-extrabold text-blue-900"><?php echo number_format($luasHasil, 2); ?></div>
            <p class="text-xs text-blue-600 font-mono">
                Panjang (<?php echo $panjangInput; ?>) &times; Lebar (<?php echo $lebarInput; ?>)
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 text-center text-xs">
            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                <span class="text-slate-400 font-medium">Dimensi Bangun</span>
                <p class="font-bold text-slate-800 text-sm mt-0.5"><?php echo $panjangInput; ?> &times; <?php echo $lebarInput; ?></p>
            </div>
            <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                <span class="text-slate-400 font-medium">Keliling Bidang</span>
                <p class="font-bold text-slate-800 text-sm mt-0.5"><?php echo number_format($kelilingHasil, 2); ?></p>
            </div>
        </div>

        <!-- Form Ubah Dimensi -->
        <form method="GET" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="panjang" class="block text-xs font-semibold text-slate-600 mb-1">Panjang:</label>
                    <input type="number" id="panjang" name="panjang" step="0.1" min="0.1" value="<?php echo $panjangInput; ?>" required
                           class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label for="lebar" class="block text-xs font-semibold text-slate-600 mb-1">Lebar:</label>
                    <input type="number" id="lebar" name="lebar" step="0.1" min="0.1" value="<?php echo $lebarInput; ?>" required
                           class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs py-2 rounded-lg transition">
                Hitung Ulang
            </button>
        </form>
    </div>
</body>
</html>
