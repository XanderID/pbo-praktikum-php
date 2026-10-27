<?php
declare(strict_types=1);

// Percobaan D: Method Overloading (__call dan __callStatic)
// Modul Praktikum PBO Pertemuan 4
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class LayananMahasiswa
{
    public function __construct(
        private string $nim,
        private string $nama,
        private string $prodi = "Teknik Informatika"
    ) {}

    // Method publik biasa yang dideklarasikan secara eksplisit
    public function getNamaResmi(): string
    {
        return strtoupper($this->nama) . " (" . $this->nim . ")";
    }

    /**
     * Magic Method __call: Berjalan saat memanggil method instance yang tidak dideklarasikan
     */
    public function __call(string $namaMethod, array $argumen): mixed
    {
        // 1. Menangani method dinamis cetakRingkas
        if ($namaMethod === 'cetakRingkas' && count($argumen) === 0) {
            return "Ringkasan: " . $this->nim . " - " . $this->nama . " [" . $this->prodi . "]";
        }

        // 2. Menangani method dinamis sapa
        if ($namaMethod === 'sapa') {
            $panggilan = $argumen[0] ?? 'Rekan';
            $waktu = $argumen[1] ?? 'Hari ini';
            return "Selamat " . $waktu . ", " . $panggilan . " " . $this->nama . "!";
        }

        // 3. Menangani method dinamis formatKopSurat
        if ($namaMethod === 'formatKopSurat') {
            return "UNIVERSITAS MUHAMMADIYAH SUKABUMI | Program Studi " . $this->prodi . " | NIM: " . $this->nim;
        }

        // Jika method tidak dikenali dalam daftar handler, lemparkan BadMethodCallException
        throw new BadMethodCallException("Method '{$namaMethod}()' tidak tersedia atau tidak diizinkan pada kelas LayananMahasiswa.");
    }

    /**
     * Magic Method __callStatic: Menangani method statis yang tidak dideklarasikan
     */
    public static function __callStatic(string $namaMethod, array $argumen): mixed
    {
        if ($namaMethod === 'infoVersiLayanan') {
            return "Layanan Mahasiswa v4.2 - Engine Overloading PHP 8+";
        }
        throw new BadMethodCallException("Method statis '{$namaMethod}()' tidak tersedia.");
    }
}

// Inisialisasi Objek
$layanan = new LayananMahasiswa("2530521082", "Muhamad Mulqi Adiyat Abdilah Ruswandi", "Teknik Informatika");

// Pengujian 1: Method biasa
$outputBiasa = $layanan->getNamaResmi();

// Pengujian 2: Pemanggilan method dinamis melalui __call()
$outputRingkas = $layanan->cetakRingkas();
$outputSapa = $layanan->sapa("Saudara", "Pagi");
$outputKop = $layanan->formatKopSurat();

// Pengujian 3: Pemanggilan method statis dinamis melalui __callStatic()
$outputStatis = LayananMahasiswa::infoVersiLayanan();

// Pengujian 4: Menangkap BadMethodCallException saat memanggil method tidak terdaftar
$pesanGalatMethod = "";
try {
    $layanan->hapusSeluruhDataKampus(); // Method tidak dikenal
} catch (BadMethodCallException $e) {
    $pesanGalatMethod = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>04 - Overloading Method | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Method Overloading"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 4.4: Dynamic Method Dispatching
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Overloading Method dengan __call()</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Mempelajari mekanisme penanganan pemanggilan method instance yang tidak dideklarasikan via __call() dan method statis via __callStatic(), 
                serta penegakan integritas menggunakan BadMethodCallException.
            </p>
        </div>

        <!-- Teori Kritis -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">Konsep & Kegunaan __call()</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Method <code>__call()</code> bertindak sebagai <em>fallback handler</em> (penampung terakhir) saat interpreter PHP menemukan 
                instruksi pemanggilan method yang tidak ada atau berstatus private/protected dari luar objek. 
                Hal ini memungkinkan pembuatan alias dinamis, proxy design pattern, adapter, atau API wrapping yang fleksibel.
            </p>
        </div>

        <!-- Hasil Pengujian Method Dinamis -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Daftar Hasil Pengujian Method</h3>

            <div class="space-y-3 text-xs">
                
                <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-slate-800">1. Method Biasa (Eksplisit): <code>getNamaResmi()</code></span>
                        <span class="bg-slate-200 text-slate-700 text-[10px] font-semibold px-2 py-0.5 rounded">Standard Method</span>
                    </div>
                    <p class="font-mono text-slate-700"><?php echo htmlspecialchars($outputBiasa); ?></p>
                </div>

                <div class="bg-blue-50/70 p-3.5 rounded-xl border border-blue-200 space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-blue-900">2. Method Dinamis 1: <code>cetakRingkas()</code> via __call()</span>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-semibold px-2 py-0.5 rounded">Magic __call</span>
                    </div>
                    <p class="font-mono text-blue-950"><?php echo htmlspecialchars($outputRingkas); ?></p>
                </div>

                <div class="bg-blue-50/70 p-3.5 rounded-xl border border-blue-200 space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-blue-900">3. Method Dinamis 2 dengan Argumen: <code>sapa('Saudara', 'Pagi')</code></span>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-semibold px-2 py-0.5 rounded">Magic __call (Args)</span>
                    </div>
                    <p class="font-mono text-blue-950"><?php echo htmlspecialchars($outputSapa); ?></p>
                </div>

                <div class="bg-blue-50/70 p-3.5 rounded-xl border border-blue-200 space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-blue-900">4. Method Dinamis 3: <code>formatKopSurat()</code></span>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-semibold px-2 py-0.5 rounded">Magic __call</span>
                    </div>
                    <p class="font-mono text-blue-950"><?php echo htmlspecialchars($outputKop); ?></p>
                </div>

                <div class="bg-emerald-50 p-3.5 rounded-xl border border-emerald-200 space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-emerald-900">5. Method Statis Dinamis: <code>LayananMahasiswa::infoVersiLayanan()</code></span>
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-semibold px-2 py-0.5 rounded">Magic __callStatic</span>
                    </div>
                    <p class="font-mono text-emerald-950"><?php echo htmlspecialchars($outputStatis); ?></p>
                </div>

            </div>
        </div>

        <!-- Pengujian Pelemparan BadMethodCallException -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Uji Kesalahan & Pelemparan BadMethodCallException</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Ketika pemanggil mencoba mengeksekusi method yang tidak dikenal (misal <code>$layanan->hapusSeluruhDataKampus()</code>), 
                implementasi yang baik wajib melempar <code>BadMethodCallException</code> untuk memberi tahu pemrogram bahwa operasi tidak valid.
            </p>
            <div class="bg-rose-50 border border-rose-200 p-3.5 rounded-xl text-xs space-y-1">
                <span class="font-bold text-rose-900 block">Eksepsi Berhasil Dicegah & Ditangkap:</span>
                <p class="font-mono text-rose-800"><?php echo htmlspecialchars($pesanGalatMethod); ?></p>
                <p class="text-slate-600 mt-1">Status: Terbukti bahwa sistem tidak mengizinkan pemanggilan liar yang tidak terdaftar dalam routing __call().</p>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex justify-between items-center pt-2">
            <a href="03_overloading_property.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Overloading Property</a>
            <a href="05_studi_kasus_buku.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Lanjut ke Studi Kasus Kelas Buku
            </a>
        </div>

    </div>
</body>
</html>
