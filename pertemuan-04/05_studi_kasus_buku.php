<?php
declare(strict_types=1);

// Latihan Mandiri 2, 3, 4, dan 5: Kelas Buku Perpustakaan
// Modul Praktikum PBO Pertemuan 4
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

// Log penampung siklus hidup objek Buku
$logSiklusBuku = [];

class Buku
{
    private array $metadataTambahan = [];

    /**
     * Latihan 2: Constructor dengan parameter judul, penulis, dan tahun terbit
     */
    public function __construct(
        public string $judul,
        public string $penulis,
        public int $tahun = 2024,
        public string $kategori = "Umum"
    ) {
        global $logSiklusBuku;
        $logSiklusBuku[] = "Constructor Buku: '{$this->judul}' karya {$this->penulis} ({$this->tahun}) berhasil diinstansiasi.";
    }

    /**
     * Latihan 2: Method tampilInfo() untuk menampilkan detail buku
     */
    public function tampilInfo(): string
    {
        return sprintf("Buku: '%s' | Penulis: %s | Tahun: %d | Kategori: %s",
            $this->judul, $this->penulis, $this->tahun, $this->kategori);
    }

    // Latihan 4: Magic methods untuk atribut dinamis tambahan (ISBN, Penerbit, Stok)
    public function __set(string $kunci, mixed $nilai): void
    {
        $this->metadataTambahan[$kunci] = $nilai;
    }

    public function __get(string $kunci): mixed
    {
        return $this->metadataTambahan[$kunci] ?? null;
    }

    public function __isset(string $kunci): bool
    {
        return isset($this->metadataTambahan[$kunci]);
    }

    public function __unset(string $kunci): void
    {
        unset($this->metadataTambahan[$kunci]);
    }

    // Latihan 5: Method Overloading __call()
    public function __call(string $method, array $args): mixed
    {
        if ($method === 'ringkasanKatalog') {
            return "[KATALOG #" . ($this->metadataTambahan['isbn'] ?? 'NO-ISBN') . "] " . $this->judul . " (" . $this->tahun . ")";
        }
        throw new BadMethodCallException("Method '{$method}()' tidak didefinisikan pada kelas Buku.");
    }

    /**
     * Latihan 3: Destructor demonstrasi siklus hidup objek Buku
     */
    public function __destruct()
    {
        global $logSiklusBuku;
        $logSiklusBuku[] = "Destructor Buku: Objek '{$this->judul}' dibebaskan dari memori sistem.";
    }
}

// Latihan 2: Membuat tiga objek buku pustaka
$buku1 = new Buku("Pemrograman Berorientasi Objek Modern dengan PHP 8", "Prajoko, M.Kom", 2024, "Informatika");
$buku2 = new Buku("Struktur Data & Algoritma Tingkat Lanjut", "Asep Budiman Kusdinar, M.T.", 2023, "Komputasi");
$buku3 = new Buku("Arsitektur Sistem Cloud & Microservices", "Muhamad Mulqi Adiyat Abdilah Ruswandi", 2026, "Rekayasa Perangkat Lunak");

// Latihan 4: Menambahkan atribut dinamis
$buku1->isbn = "978-602-001-1";
$buku1->penerbit = "UMMI Press";
$buku1->stokRak = 12;

$buku2->isbn = "978-602-002-2";
$buku3->isbn = "978-602-003-3";

// Latihan 5: Pengujian __call()
$katalogBuku1 = $buku1->ringkasanKatalog();
$katalogBuku3 = $buku3->ringkasanKatalog();

// Latihan 3: Simulasi pelepasan referensi alias pada buku terpisah
$logSiklusBuku[] = "--- Mulai Simulasi Alias Referensi Latihan 3 ---";
$bukuUji = new Buku("Buku Pengujian Siklus Memori", "Tim Laboratorium", 2025);
$aliasBuku = $bukuUji; // Dua referensi
$logSiklusBuku[] = "Menjalankan: unset(\$bukuUji)...";
unset($bukuUji);
$logSiklusBuku[] = "Kondisi: Objek masih dipegang oleh \$aliasBuku, destructor belum terpanggil.";
$logSiklusBuku[] = "Menjalankan: unset(\$aliasBuku)...";
unset($aliasBuku); // Destructor terpanggil di sini
$logSiklusBuku[] = "--- Selesai Simulasi Alias Referensi ---";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>05 - Studi Kasus Kelas Buku | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Studi Kasus Kelas Buku"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Latihan Mandiri Formatif 2 - 5
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Studi Kasus: Entitas Buku Perpustakaan</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Implementasi terpadu kelas Buku mencakup Constructor berparameter, method tampilInfo(), Destructor demonstratif, 
                Property Overloading untuk ISBN dan metadata rak, serta Method Overloading ringkasanKatalog().
            </p>
        </div>

        <!-- Daftar Tiga Objek Buku -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">Daftar Objek Buku (Latihan 2 & 4)</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Kartu Buku 1 -->
                <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-2 text-xs flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Buku 1</span>
                        <h3 class="font-bold text-sm text-slate-900"><?php echo htmlspecialchars($buku1->judul); ?></h3>
                        <p class="text-slate-500">Penulis: <strong><?php echo htmlspecialchars($buku1->penulis); ?></strong></p>
                        <p class="text-slate-500">Tahun: <?php echo (int)$buku1->tahun; ?> | <?php echo htmlspecialchars($buku1->kategori); ?></p>
                        <div class="pt-2 border-t border-slate-200 space-y-0.5 font-mono text-[11px] text-blue-900">
                            <div>ISBN: <?php echo htmlspecialchars((string)$buku1->isbn); ?></div>
                            <div>Penerbit: <?php echo htmlspecialchars((string)$buku1->penerbit); ?></div>
                            <div>Stok: <?php echo (int)$buku1->stokRak; ?> Eksemplar</div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-600 font-mono">
                        <?php echo htmlspecialchars($katalogBuku1); ?>
                    </div>
                </div>

                <!-- Kartu Buku 2 -->
                <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-2 text-xs flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Buku 2</span>
                        <h3 class="font-bold text-sm text-slate-900"><?php echo htmlspecialchars($buku2->judul); ?></h3>
                        <p class="text-slate-500">Penulis: <strong><?php echo htmlspecialchars($buku2->penulis); ?></strong></p>
                        <p class="text-slate-500">Tahun: <?php echo (int)$buku2->tahun; ?> | <?php echo htmlspecialchars($buku2->kategori); ?></p>
                        <div class="pt-2 border-t border-slate-200 space-y-0.5 font-mono text-[11px] text-blue-900">
                            <div>ISBN: <?php echo htmlspecialchars((string)$buku2->isbn); ?></div>
                            <div>Penerbit: Standard Academic</div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-600">
                        Method: <code>tampilInfo()</code> siap pakai
                    </div>
                </div>

                <!-- Kartu Buku 3 -->
                <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-2 text-xs flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Buku 3</span>
                        <h3 class="font-bold text-sm text-slate-900"><?php echo htmlspecialchars($buku3->judul); ?></h3>
                        <p class="text-slate-500">Penulis: <strong><?php echo htmlspecialchars($buku3->penulis); ?></strong></p>
                        <p class="text-slate-500">Tahun: <?php echo (int)$buku3->tahun; ?> | <?php echo htmlspecialchars($buku3->kategori); ?></p>
                        <div class="pt-2 border-t border-slate-200 space-y-0.5 font-mono text-[11px] text-blue-900">
                            <div>ISBN: <?php echo htmlspecialchars((string)$buku3->isbn); ?></div>
                            <div>Penerbit: Tech Innovation Lab</div>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-600 font-mono">
                        <?php echo htmlspecialchars($katalogBuku3); ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Log Alur Siklus Hidup & Demonstrasi Alias Latihan 3 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Log Siklus Hidup Objek Buku (Latihan 3: Pengaruh Alias Objek)</h3>
            <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl space-y-1 text-xs font-mono text-slate-700">
                <?php foreach ($logSiklusBuku as $logLine): ?>
                    <div class="<?php echo str_contains($logLine, 'Destructor') ? 'text-rose-700 font-bold' : (str_contains($logLine, 'Simulasi') ? 'text-blue-800 font-semibold' : ''); ?>">
                        &bull; <?php echo htmlspecialchars($logLine); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">
                Pembuktian: Saat <code>unset($bukuUji)</code> dijalankan, destructor <strong>tidak langsung berjalan</strong> karena variabel 
                <code>$aliasBuku</code> masih menyimpan pointer ke instance objek yang sama. Destructor baru aktif tepat setelah referensi 
                terakhir <code>$aliasBuku</code> dilepaskan.
            </p>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex justify-between items-center pt-2">
            <a href="04_overloading_method.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Overloading Method</a>
            <a href="index.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Buka Aplikasi Utama CRUD Mahasiswa
            </a>
        </div>

    </div>
</body>
</html>
