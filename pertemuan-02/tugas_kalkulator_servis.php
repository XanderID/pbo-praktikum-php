<?php
// Tugas Mandiri Bab 9 - Sistem Estimasi Billing Servis Kendaraan (AutoTech Pro)
// Disusun oleh: Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C

/**
 * Menghitung rincian biaya servis, diskon, DPP, PPN 11%, dan total akhir
 *
 * @param float $biayaJasa
 * @param float $biayaPart
 * @param float $persenDiskon
 * @param float $tarifPajak
 * @return array<string, float>
 */
function hitungTotalBiayaServis($biayaJasa, $biayaPart, $persenDiskon, $tarifPajak = 0.11) {
    $subtotalKotor = $biayaJasa + $biayaPart;
    $nominalPotongan = $subtotalKotor * $persenDiskon;
    $dasarPengenaanPajak = $subtotalKotor - $nominalPotongan;
    $nominalPajak = $dasarPengenaanPajak * $tarifPajak;
    $grandTotalBayar = $dasarPengenaanPajak + $nominalPajak;

    return [
        'subtotal'       => (float) $subtotalKotor,
        'diskon_nominal' => (float) $nominalPotongan,
        'dpp'            => (float) $dasarPengenaanPajak,
        'pajak_ppn'      => (float) $nominalPajak,
        'grand_total'    => (float) $grandTotalBayar
    ];
}

/**
 * Rekomendasi inspeksi berkala berdasarkan jarak tempuh odometer
 *
 * @param int $kilometer
 * @return string
 */
function rekomendasiInspeksi($kilometer) {
    if ($kilometer >= 60000) {
        return "Rekomendasi: Wajib kuras oli transmisi, ganti timing belt, dan kuras cairan radiator.";
    } elseif ($kilometer >= 30000) {
        return "Rekomendasi: Lakukan rotasi ban, pembersihan throttle body, dan pengecekan kampas rem.";
    } else {
        return "Rekomendasi: Servis berkala standar (ganti oli mesin, filter oli, dan general check-up).";
    }
}

// Inisialisasi variabel menggunakan minimal 4 tipe data berbeda
$namaPelanggan   = "Muhamad Mulqi";           // String
$nomorPolisi     = "F 2530 UMI";              // String
$merekKendaraan  = "Honda Civic RS";          // String
$kategoriPaket   = "berkala";                 // String

$jarakTempuhKm   = 35400;                     // Integer
$tahunPerakitan  = 2023;                      // Integer
$estimasiWaktuJam= 2;                         // Integer

$biayaJasaDasar  = 350000.0;                  // Float
$biayaSukuCadang = 450000.0;                  // Float
$persentasePPN   = 0.11;                      // Float

$isMemberVip     = true;                      // Boolean
$garansiPabrik   = false;                     // Boolean
$opsiCuciGratis  = false;                     // Boolean

$checklistInspeksi = [                        // Array
    "Pemeriksaan Kualitas Oli Mesin",
    "Pengecekan Ketebalan Kampas Rem",
    "Pengujian Tegangan Aki",
    "Pembersihan Filter Udara & AC",
    "Pemeriksaan Tekanan Angin Ban",
    "Pengecekan Lampu & Kelistrikan",
    "Uji Pengapian & Emisi Gas Buang",
    "Inspeksi Kaki-kaki Kendaraan"
];

// Pemrosesan data form saat dikirimkan melalui metode POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $namaPelanggan   = trim($_POST['nama_pelanggan'] ?? $namaPelanggan);
    $nomorPolisi     = strtoupper(trim($_POST['nomor_polisi'] ?? $nomorPolisi));
    $merekKendaraan  = trim($_POST['merek_kendaraan'] ?? $merekKendaraan);
    $kategoriPaket   = $_POST['kategori_paket'] ?? 'berkala';
    $jarakTempuhKm   = (int)($_POST['jarak_tempuh'] ?? 0);
    $biayaSukuCadang = (float)($_POST['biaya_part'] ?? 0);
    $isMemberVip     = isset($_POST['is_member_vip']);
    $opsiCuciGratis  = isset($_POST['cuci_gratis']);
}

// Penentuan tarif jasa berdasarkan kategori paket servis
if ($kategoriPaket === 'ringan') {
    $namaPaketTeks = "Paket Servis Ringan (Quick Tune-up)";
    $biayaJasaDasar = 150000.0;
    $estimasiWaktuJam = 1;
} elseif ($kategoriPaket === 'berkala') {
    $namaPaketTeks = "Paket Servis Berkala (Periodic Maintenance)";
    $biayaJasaDasar = 350000.0;
    $estimasiWaktuJam = 2;
} elseif ($kategoriPaket === 'berat') {
    $namaPaketTeks = "Paket Servis Besar (Major Overhaul)";
    $biayaJasaDasar = 750000.0;
    $estimasiWaktuJam = 4;
} else {
    $namaPaketTeks = "Paket Standar";
    $biayaJasaDasar = 200000.0;
    $estimasiWaktuJam = 1;
}

// Perhitungan diskon berdasarkan status member VIP dan jarak tempuh
if ($isMemberVip) {
    $diskonPersen = 0.15;
    $keteranganDiskon = "Member VIP AutoTech (Diskon 15%)";
} elseif ($jarakTempuhKm >= 50000) {
    $diskonPersen = 0.05;
    $keteranganDiskon = "Loyalitas Odometer > 50.000 KM (Diskon 5%)";
} else {
    $diskonPersen = 0.0;
    $keteranganDiskon = "Tarif Reguler (Tanpa Diskon)";
}

// Pengecekan masa garansi kendaraan
if ($jarakTempuhKm <= 30000 && $tahunPerakitan >= 2023) {
    $garansiPabrik = true;
} else {
    $garansiPabrik = false;
}

// Pemanggilan fungsi kalkulasi total biaya dan rekomendasi servis
$rincianFinansial = hitungTotalBiayaServis($biayaJasaDasar, $biayaSukuCadang, $diskonPersen, $persentasePPN);
$saranMekanik = rekomendasiInspeksi($jarakTempuhKm);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoTech Pro - Estimasi Billing Servis Kendaraan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans">
    <div class="max-w-5xl mx-auto space-y-6">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-sm">Kembali ke Beranda</a>

        <!-- Bagian header kartu -->
        <header class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4 shadow-md">
            <div class="space-y-1">
                <span class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                    Tugas Praktikum Mandiri Bab 9
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white mt-1">AutoTech Service Center Pro</h1>
                <p class="text-blue-200 text-xs md:text-sm">Sistem Komputasi Billing Servis & Perawatan Berkala Kendaraan</p>
            </div>
            <div class="bg-white/10 px-4 py-2 rounded-xl text-xs text-blue-200 border border-white/20">
                Mahasiswa: <strong>Muhamad Mulqi</strong> (TI 3C)
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Kolom Kiri: Form Input & Checklist Inspeksi -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2">Form Data Kendaraan & Layanan</h2>
                    
                    <form method="POST" class="space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Pemilik Kendaraan:</label>
                            <input type="text" name="nama_pelanggan" value="<?php echo htmlspecialchars($namaPelanggan); ?>" required
                                   class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Nomor Polisi (Plat):</label>
                                <input type="text" name="nomor_polisi" value="<?php echo htmlspecialchars($nomorPolisi); ?>" required
                                       class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Model / Merek Mobil:</label>
                                <input type="text" name="merek_kendaraan" value="<?php echo htmlspecialchars($merekKendaraan); ?>" required
                                       class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Pilihan Paket Servis:</label>
                                <select name="kategori_paket" class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="ringan" <?php echo $kategoriPaket === 'ringan' ? 'selected' : ''; ?>>Servis Ringan</option>
                                    <option value="berkala" <?php echo $kategoriPaket === 'berkala' ? 'selected' : ''; ?>>Servis Berkala</option>
                                    <option value="berat" <?php echo $kategoriPaket === 'berat' ? 'selected' : ''; ?>>Servis Besar</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Jarak Tempuh (KM):</label>
                                <input type="number" name="jarak_tempuh" min="0" value="<?php echo (int)$jarakTempuhKm; ?>" required
                                       class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Biaya Suku Cadang & Oli (Rp):</label>
                            <input type="number" name="biaya_part" min="0" step="5000" value="<?php echo (float)$biayaSukuCadang; ?>" required
                                   class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_member_vip" value="1" <?php echo $isMemberVip ? 'checked' : ''; ?> class="rounded text-blue-600">
                                <span class="font-medium text-slate-700">Kartu Member VIP AutoTech (Diskon 15%)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="cuci_gratis" value="1" <?php echo $opsiCuciGratis ? 'checked' : ''; ?> class="rounded text-blue-600">
                                <span class="font-medium text-slate-700">Layanan Cuci Mobil & Vakum</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold text-xs py-2.5 rounded-lg transition shadow-sm">
                            Hitung Estimasi Tagihan
                        </button>
                    </form>
                </div>

                <!-- Perulangan foreach untuk menampilkan checklist inspeksi -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Checklist Inspeksi Mekanis (Foreach Loop)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <?php foreach ($checklistInspeksi as $nomor => $item): ?>
                            <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100 flex items-center gap-2">
                                <span class="text-emerald-600 font-bold text-xs">[V]</span>
                                <span class="text-slate-700"><?php echo htmlspecialchars($item); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Rincian invoice dan proyeksi servis -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border-t-4 border-blue-800 border-x border-b border-slate-200 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Invoice Estimasi Biaya</h2>
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Tervalidasi</span>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Pelanggan</span><span class="font-bold text-slate-800"><?php echo htmlspecialchars($namaPelanggan); ?></span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Kendaraan</span><span class="font-bold text-slate-800"><?php echo htmlspecialchars($merekKendaraan) . " (" . htmlspecialchars($nomorPolisi) . ")"; ?></span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Odometer</span><span class="font-bold text-slate-800"><?php echo number_format($jarakTempuhKm, 0, ',', '.'); ?> KM</span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Paket Terpilih</span><span class="font-bold text-slate-800"><?php echo htmlspecialchars($namaPaketTeks); ?></span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Durasi Pengerjaan</span><span class="font-bold text-slate-800"><?php echo (int)$estimasiWaktuJam; ?> Jam</span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Status Garansi</span><span class="<?php echo $garansiPabrik ? 'text-emerald-700' : 'text-slate-500'; ?> font-bold"><?php echo $garansiPabrik ? 'Garansi Aktif' : 'Garansi Berakhir'; ?></span></div>
                        <div class="py-2 flex justify-between"><span class="text-slate-500">Skema Diskon</span><span class="font-bold text-blue-700"><?php echo htmlspecialchars($keteranganDiskon); ?></span></div>
                    </div>

                    <div class="bg-blue-50/70 border border-blue-200 p-3 rounded-lg text-xs text-blue-900">
                        <strong>Catatan Mekanik:</strong><br><?php echo htmlspecialchars($saranMekanik); ?>
                    </div>

                    <!-- Rincian perhitungan finansial -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600"><span>Biaya Jasa Bengkel:</span><span>Rp <?php echo number_format($rincianFinansial['subtotal'] - $biayaSukuCadang, 0, ',', '.'); ?></span></div>
                        <div class="flex justify-between text-slate-600"><span>Biaya Suku Cadang & Oli:</span><span>Rp <?php echo number_format($biayaSukuCadang, 0, ',', '.'); ?></span></div>
                        <div class="flex justify-between text-rose-600 font-semibold"><span>Potongan Diskon (<?php echo ($diskonPersen * 100); ?>%):</span><span>- Rp <?php echo number_format($rincianFinansial['diskon_nominal'], 0, ',', '.'); ?></span></div>
                        <div class="flex justify-between text-slate-600"><span>Dasar Pengenaan Pajak (DPP):</span><span>Rp <?php echo number_format($rincianFinansial['dpp'], 0, ',', '.'); ?></span></div>
                        <div class="flex justify-between text-slate-600"><span>PPN 11%:</span><span>Rp <?php echo number_format($rincianFinansial['pajak_ppn'], 0, ',', '.'); ?></span></div>
                        
                        <div class="pt-2 border-t border-slate-300 flex justify-between items-center text-sm font-extrabold text-blue-900">
                            <span>Total Bayar:</span>
                            <span class="text-base text-blue-700">Rp <?php echo number_format($rincianFinansial['grand_total'], 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Perulangan for untuk proyeksi jadwal servis berkala -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Proyeksi Servis Mendatang (For Loop)</h3>
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600">
                                <th class="p-2">Periode</th>
                                <th class="p-2">Target KM</th>
                                <th class="p-2">Jenis Servis</th>
                                <th class="p-2">Est. Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php
                            for ($tahap = 1; $tahap <= 5; $tahap++) {
                                $targetKm = $jarakTempuhKm + ($tahap * 5000);
                                $isMajor = ($targetKm % 20000 === 0);
                                $jenis = $isMajor ? "Servis Besar" : "Servis Rutin";
                                $est = $isMajor ? 850000 : 350000;
                                ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="p-2 text-slate-400">Ke-<?php echo $tahap; ?></td>
                                    <td class="p-2 font-bold"><?php echo number_format($targetKm, 0, ',', '.'); ?> KM</td>
                                    <td class="p-2"><?php echo $jenis; ?></td>
                                    <td class="p-2">Rp <?php echo number_format($est, 0, ',', '.'); ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
