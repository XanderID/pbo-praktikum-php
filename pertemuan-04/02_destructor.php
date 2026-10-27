<?php
declare(strict_types=1);

// Percobaan B: Destructor dan Siklus Hidup Objek
// Modul Praktikum PBO Pertemuan 4
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

// Log pelacak eksekusi untuk visualisasi di antarmuka web
$logSiklus = [];

class DemoSiklusHidup
{
    public function __construct(public string $namaObjek)
    {
        global $logSiklus;
        $logSiklus[] = [
            'fase' => 'Constructor',
            'pesan' => "Objek '{$this->namaObjek}' berhasil dialokasikan di memori heap oleh __construct().",
            'tipe' => 'info'
        ];
    }

    public function lakukanOperasi(string $kegiatan): void
    {
        global $logSiklus;
        $logSiklus[] = [
            'fase' => 'Method Aktif',
            'pesan' => "Objek '{$this->namaObjek}' menjalankan method: {$kegiatan}.",
            'tipe' => 'aktif'
        ];
    }

    public function __destruct()
    {
        global $logSiklus;
        $logSiklus[] = [
            'fase' => 'Destructor',
            'pesan' => "Destructor __destruct() berjalan: Referensi objek '{$this->namaObjek}' telah habis. Memori dibersihkan.",
            'tipe' => 'destruct'
        ];
    }
}

// Skenario 1: Objek Tunggal langsung di-unset
$logSiklus[] = ['fase' => 'Skenario 1', 'pesan' => "Memulai Skenario 1: Objek tunggal dengan referensi tunggal.", 'tipe' => 'skenario'];
$objekA = new DemoSiklusHidup("Server-Gateway-1");
$objekA->lakukanOperasi("Inisialisasi Port Jaringan");
$logSiklus[] = ['fase' => 'Aksi', 'pesan' => "Menjalankan perintah: unset(\$objekA)...", 'tipe' => 'aksi'];
unset($objekA); // Langsung memicu destructor karena referensi habis
$logSiklus[] = ['fase' => 'Status', 'pesan' => "Variabel \$objekA kini bernilai null/unassigned.", 'tipe' => 'info'];

// Skenario 2: Dua variabel menunjuk pada satu objek yang sama (Multi-Reference)
$logSiklus[] = ['fase' => 'Skenario 2', 'pesan' => "Memulai Skenario 2: Dua variabel merujuk pada objek yang sama (\$ref1 = \$ref2).", 'tipe' => 'skenario'];
$ref1 = new DemoSiklusHidup("Database-Pool-Shared");
$ref2 = $ref1; // $ref2 menunjuk ke objek yang sama di memori
$ref1->lakukanOperasi("Membuka Koneksi Pool");

$logSiklus[] = ['fase' => 'Aksi', 'pesan' => "Menjalankan perintah: unset(\$ref1)...", 'tipe' => 'aksi'];
unset($ref1); // Destructor BELUM berjalan karena $ref2 masih memegang objek!
$logSiklus[] = ['fase' => 'Pemeriksaan', 'pesan' => "Periksa: \$ref1 sudah di-unset, tetapi objek MASIH HIDUP karena masih dipegang \$ref2.", 'tipe' => 'peringatan'];

$ref2->lakukanOperasi("Query Transaksi dari \$ref2");
$logSiklus[] = ['fase' => 'Aksi', 'pesan' => "Menjalankan perintah: unset(\$ref2) (referensi terakhir)...", 'tipe' => 'aksi'];
unset($ref2); // Barulah di sini destructor berjalan!
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>02 - Destructor & Siklus Hidup | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Destructor & Siklus Hidup"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 4.2: Manajemen Memori PHP
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Destructor & Siklus Hidup Objek</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Memahami kapan method __destruct() dipanggil, menganalisis mekanisme pelepasan referensi variabel di memori, 
                serta membedakan antara destruktor sistem dan operasi hapus record pada aplikasi data.
            </p>
        </div>

        <!-- Perbedaan Kritis -->
        <div class="bg-amber-50 border border-amber-200 p-5 rounded-2xl space-y-2 text-xs">
            <span class="font-bold text-amber-900 text-sm block">Catatan Akademis Dosen Pengampu:</span>
            <p class="text-amber-800 leading-relaxed">
                Method <strong>__destruct()</strong> adalah mekanisme internal interpreter PHP untuk membebaskan memori objek 
                saat siklus hidupnya berakhir. <strong>Destructor bukan dan tidak boleh dijadikan pengganti method hapus() pada CRUD</strong>. 
                Menghapus data mahasiswa dari array atau session adalah logika bisnis aplikasi, bukan urusan destructor.
            </p>
        </div>

        <!-- Visualisasi Pelacakan Alur Siklus Hidup -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-blue-900">Kronologi Alur Eksekusi Memori</h2>
                <span class="text-xs text-slate-400">Total Peristiwa: <?php echo count($logSiklus); ?> Langkah</span>
            </div>

            <div class="space-y-2 text-xs font-mono">
                <?php foreach ($logSiklus as $index => $item): ?>
                    <?php
                    $bgClass = "bg-slate-50 border-slate-200 text-slate-700";
                    $badgeClass = "bg-slate-200 text-slate-800";
                    if ($item['tipe'] === 'skenario') {
                        $bgClass = "bg-blue-50/70 border-blue-200 text-blue-900 font-bold";
                        $badgeClass = "bg-blue-800 text-white";
                    } elseif ($item['tipe'] === 'destruct') {
                        $bgClass = "bg-rose-50 border-rose-200 text-rose-900";
                        $badgeClass = "bg-rose-600 text-white font-bold";
                    } elseif ($item['tipe'] === 'aksi') {
                        $bgClass = "bg-slate-100 border-slate-300 text-slate-900 font-semibold";
                        $badgeClass = "bg-slate-700 text-white";
                    } elseif ($item['tipe'] === 'peringatan') {
                        $bgClass = "bg-amber-50 border-amber-200 text-amber-900";
                        $badgeClass = "bg-amber-600 text-white";
                    } elseif ($item['tipe'] === 'aktif') {
                        $bgClass = "bg-emerald-50 border-emerald-200 text-emerald-900";
                        $badgeClass = "bg-emerald-600 text-white";
                    }
                    ?>
                    <div class="p-3 rounded-xl border <?php echo $bgClass; ?> flex items-start gap-3">
                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded <?php echo $badgeClass; ?> shrink-0">
                            <?php echo htmlspecialchars($item['fase']); ?>
                        </span>
                        <div class="leading-relaxed">
                            <?php echo htmlspecialchars($item['pesan']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Penjelasan Mengapa unset() Tidak Selalu Membunuh Objek -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Analisis Hasil Eksperimen</h3>
            <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
                <p>
                    Pada <strong>Skenario 1</strong>, variabel <code>$objekA</code> merupakan satu-satunya referensi yang memegang objek. 
                    Saat <code>unset($objekA)</code> dipanggil, reference counter objek menjadi nol, sehingga PHP langsung menjalankan 
                    <code>__destruct()</code> saat itu juga.
                </p>
                <p>
                    Pada <strong>Skenario 2</strong>, saat <code>$ref2 = $ref1</code>, terdapat 2 referensi ke objek yang sama di memori heap. 
                    Saat <code>unset($ref1)</code> dijalankan, objek <strong>tidak hancur</strong> karena <code>$ref2</code> masih merujuk 
                    pada objek tersebut. Destructor baru dipanggil setelah <code>unset($ref2)</code> dijalankan atau saat siklus skrip berakhir.
                </p>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex justify-between items-center pt-2">
            <a href="01_constructor.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Percobaan Constructor</a>
            <a href="03_overloading_property.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Lanjut ke Overloading Property
            </a>
        </div>

    </div>
</body>
</html>
