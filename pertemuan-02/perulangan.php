<?php
// Latihan 3: Perulangan angka 1 sampai 10 menggunakan for loop
// Menampilkan deret angka beserta klasifikasi ganjil dan genap

$batasAwal = 1;
$batasAkhir = 10;
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3: Perulangan Angka</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen flex items-center justify-center">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-xs">Kembali ke Beranda</a>

        <div>
            <h1 class="text-xl font-bold text-slate-900">Perulangan For (Angka 1 - 10)</h1>
            <p class="text-xs text-slate-500">Mencetak angka berurutan dan mengidentifikasi bilangan ganjil atau genap</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-center border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 font-semibold">
                        <th class="p-2">Iterasi</th>
                        <th class="p-2">Angka</th>
                        <th class="p-2">Klasifikasi</th>
                        <th class="p-2">Kuadrat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php
                    // Loop for dari 1 sampai 10
                    for ($i = $batasAwal; $i <= $batasAkhir; $i++) {
                        $total += $i;
                        $isGenap = ($i % 2 === 0);
                        $kuadrat = $i * $i;
                        ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-2 text-slate-400">Ke-<?php echo $i; ?></td>
                            <td class="p-2 font-bold text-slate-900"><?php echo $i; ?></td>
                            <td class="p-2">
                                <span class="<?php echo $isGenap ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800'; ?> px-2 py-0.5 rounded text-[10px] font-semibold">
                                    <?php echo $isGenap ? 'Genap' : 'Ganjil'; ?>
                                </span>
                            </td>
                            <td class="p-2 font-mono text-slate-600"><?php echo $kuadrat; ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Ringkasan akumulasi -->
        <div class="bg-blue-50 border border-blue-200 text-blue-900 p-3.5 rounded-xl flex justify-between items-center text-xs">
            <span>Total Penjumlahan (1-10): <strong class="text-blue-950 font-bold"><?php echo $total; ?></strong></span>
            <span>Rata-rata: <strong class="text-blue-950 font-bold"><?php echo $total / $batasAkhir; ?></strong></span>
        </div>
    </div>
</body>
</html>
