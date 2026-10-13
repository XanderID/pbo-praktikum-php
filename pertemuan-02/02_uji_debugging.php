<?php
/**
 * Uji kesalahan sintaks dan analisis debugging interpreter PHP (Modul Bab 8)
 * Pembuktian kasus error umum dan solusi perbaikannya
 *
 * @author Muhamad Mulqi Adiyat Abdilah Ruswandi <muhamadmulqiaar@ummi.ac.id>
 * @var string $namaMahasiswa
 */

$namaMahasiswa = "Muhamad Mulqi Adiyat Abdilah Ruswandi";
$nimMahasiswa  = "2530521082";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>02 - Uji Debugging Sintaks PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans">
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="index.php" class="inline-block text-blue-700 hover:text-blue-900 font-semibold text-sm">Kembali ke Beranda</a>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Modul Bab 8: Praktikum PBO
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Uji Kesalahan Sintaks & Debugging</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Membiasakan proses debugging mandiri: membaca pesan kesalahan interpreter PHP, menelusuri nomor baris kesalahan, mengoreksi sintaks, dan memvalidasi ulang kode program.
            </p>
            <div class="pt-3 border-t border-blue-800 flex flex-wrap gap-4 text-xs text-blue-200">
                <span><strong>Nama:</strong> <?php echo htmlspecialchars($namaMahasiswa); ?></span>
                <span><strong>NIM:</strong> <?php echo htmlspecialchars($nimMahasiswa); ?></span>
            </div>
        </div>

        <!-- Alur Debugging Sistematis -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <h2 class="text-sm font-bold text-blue-900 uppercase tracking-wide">Langkah Debugging Sistematis</h2>
            <ol class="list-decimal list-inside text-xs md:text-sm text-slate-600 space-y-1">
                <li><strong>Baca Pesan Error:</strong> Pahami kategori galat (Parse error, Warning, Fatal error).</li>
                <li><strong>Periksa Baris Kesalahan:</strong> Telusuri nomor baris yang ditunjukkan dan baris di atasnya.</li>
                <li><strong>Cek Sintaks:</strong> Periksa tanda titik koma (;), tanda kurung ({}), tanda petik, dan simbol dollar ($).</li>
                <li><strong>Lakukan Koreksi:</strong> Perbaiki penulisan kode sesuai aturan sintaks PHP.</li>
                <li><strong>Uji Eksekusi:</strong> Jalankan kembali program di browser atau terminal CLI.</li>
            </ol>
        </div>

        <!-- Kasus Kehilangan Tanda Titik Koma -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-base font-bold text-slate-900">Kasus 1: Kehilangan Tanda Titik Koma (Missing Semicolon)</h3>

            <div class="bg-rose-50 border-l-4 border-rose-500 p-3 rounded-r-lg text-xs font-mono text-rose-800">
                <strong>Pesan Interpreter:</strong><br>
                Parse error: syntax error, unexpected token "echo", expecting ";" on line 3
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs font-mono">
                <div class="bg-rose-50/50 border border-rose-200 p-3 rounded-lg text-rose-900">
                    <span class="font-sans font-bold text-rose-700 block mb-1">Kode Bermasalah:</span>
                    <pre class="whitespace-pre-wrap">$nama = "Mulqi"
echo $nama;</pre>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-lg text-emerald-900">
                    <span class="font-sans font-bold text-emerald-700 block mb-1">Kode Solusi:</span>
                    <pre class="whitespace-pre-wrap">$nama = "Mulqi";
echo $nama;</pre>
                </div>
            </div>

            <div class="bg-slate-50 p-3 rounded-lg text-xs text-slate-600 space-y-1">
                <p><strong>Penjelasan:</strong> PHP mewajibkan setiap statement diakhiri tanda titik koma (;). Karena baris sebelumnya tidak ditutup, PHP menganggap instruksi berikutnya sebagai token yang tidak valid.</p>
                <p class="text-emerald-700 font-semibold">Output Normal: Mulqi</p>
            </div>
        </div>

        <!-- Kasus Kurung Kurawal Tidak Ditutup -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-base font-bold text-slate-900">Kasus 2: Kurung Kurawal Tidak Ditutup (Unclosed Curly Brace)</h3>

            <div class="bg-rose-50 border-l-4 border-rose-500 p-3 rounded-r-lg text-xs font-mono text-rose-800">
                <strong>Pesan Interpreter:</strong><br>
                Parse error: syntax error, unexpected end of file on line 12
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs font-mono">
                <div class="bg-rose-50/50 border border-rose-200 p-3 rounded-lg text-rose-900">
                    <span class="font-sans font-bold text-rose-700 block mb-1">Kode Bermasalah:</span>
                    <pre class="whitespace-pre-wrap">if ($nilai >= 75) {
    echo "Lulus";
// Kurung kurawal penutup hilang</pre>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-lg text-emerald-900">
                    <span class="font-sans font-bold text-emerald-700 block mb-1">Kode Solusi:</span>
                    <pre class="whitespace-pre-wrap">if ($nilai >= 75) {
    echo "Lulus";
}</pre>
                </div>
            </div>

            <div class="bg-slate-50 p-3 rounded-lg text-xs text-slate-600 space-y-1">
                <p><strong>Penjelasan:</strong> Interpreter PHP mencapai akhir baris kode (EOF) namun masih menunggu penutup kurung kurawal '}' dari blok kondisi if.</p>
                <p class="text-emerald-700 font-semibold">Output Normal: Lulus</p>
            </div>
        </div>

        <!-- Kasus Variabel Belum Dideklarasikan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-base font-bold text-slate-900">Kasus 3: Variabel Belum Dideklarasikan (Undefined Variable)</h3>

            <div class="bg-rose-50 border-l-4 border-rose-500 p-3 rounded-r-lg text-xs font-mono text-rose-800">
                <strong>Pesan Interpreter:</strong><br>
                Warning: Undefined variable $total_bayar on line 4
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs font-mono">
                <div class="bg-rose-50/50 border border-rose-200 p-3 rounded-lg text-rose-900">
                    <span class="font-sans font-bold text-rose-700 block mb-1">Kode Bermasalah:</span>
                    <pre class="whitespace-pre-wrap">$totalBayar = 150000;
echo $total_bayar;</pre>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-lg text-emerald-900">
                    <span class="font-sans font-bold text-emerald-700 block mb-1">Kode Solusi:</span>
                    <pre class="whitespace-pre-wrap">$totalBayar = 150000;
echo $totalBayar;</pre>
                </div>
            </div>

            <div class="bg-slate-50 p-3 rounded-lg text-xs text-slate-600 space-y-1">
                <p><strong>Penjelasan:</strong> Nama variabel dalam PHP bersifat case-sensitive. Variabel $totalBayar dan $total_bayar dianggap sebagai dua identitas yang berbeda.</p>
                <p class="text-emerald-700 font-semibold">Output Normal: 150000</p>
            </div>
        </div>

    </div>
</body>
</html>
