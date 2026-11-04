<?php
declare(strict_types=1);

// Contoh 4: Method Overriding
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaUmum
{
    public function hitungBiaya(): int
    {
        return 5000000; // Biaya dasar UKT standar
    }
}

class MahasiswaBeasiswaOverriding extends MahasiswaUmum
{
    /**
     * Mengesampingkan (overriding) method hitungBiaya milik parent
     * Memberikan perhitungan khusus setelah mendapatkan subsidi beasiswa
     */
    public function hitungBiaya(): int
    {
        return 2000000; // Subsidi khusus mahasiswa beasiswa
    }
}

$a = new MahasiswaUmum();
$b = new MahasiswaBeasiswaOverriding();

$biayaA = $a->hitungBiaya();
$biayaB = $b->hitungBiaya();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 4 - Method Overriding | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Contoh 4 - Method Overriding"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 6.4 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Konsep Method Overriding</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Mekanisme ketika subclass mendefinisikan ulang method yang telah ada pada superclass dengan nama dan tanda tangan (*signature*) yang kompatibel, sehingga perilaku objek disesuaikan dengan kebutuhan spesifik turunan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Perbandingan Definisi Method</h2>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs text-slate-700 leading-relaxed overflow-x-auto">
                    <pre>&lt;?php
class MahasiswaUmum {
    public function hitungBiaya(): int { 
        return 5000000; 
    }
}

class MahasiswaBeasiswaOverriding extends MahasiswaUmum {
    // Overriding: Nama sama, logika disesuaikan
    public function hitungBiaya(): int { 
        return 2000000; 
    }
}

$a = new MahasiswaUmum();
$b = new MahasiswaBeasiswaOverriding();
echo $a-&gt;hitungBiaya() . ' | ' . $b-&gt;hitungBiaya();</pre>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Evaluasi Komparatif</h2>
                
                <div class="space-y-3">
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl">
                        <span class="text-xs font-semibold text-blue-900 block">Objek Parent (MahasiswaUmum):</span>
                        <span class="text-lg font-mono font-bold text-blue-800">Rp<?php echo number_format($biayaA, 0, ',', '.'); ?></span>
                    </div>

                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <span class="text-xs font-semibold text-emerald-900 block">Objek Child (MahasiswaBeasiswaOverriding):</span>
                        <span class="text-lg font-mono font-bold text-emerald-800">Rp<?php echo number_format($biayaB, 0, ',', '.'); ?> (Teroffset Subsidi)</span>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed space-y-2">
                    <h3 class="font-bold text-slate-800">Beda Overriding vs Overloading PHP:</h3>
                    <p>
                        <strong>Overriding:</strong> Mengganti implementasi method konkret milik parent pada child class dengan nama method yang sama.
                    </p>
                    <p>
                        <strong>Overloading di PHP:</strong> Menangani pemanggilan properti atau method dinamis yang belum dideklarasikan melalui *magic methods* seperti <code>__call()</code> dan <code>__set()</code> (tidak ada konsep multiple signature overloading seperti di Java/C++).
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
