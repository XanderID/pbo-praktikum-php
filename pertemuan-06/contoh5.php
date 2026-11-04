<?php
declare(strict_types=1);

// Contoh 5: Pemanggilan parent::method() dan Pemanfaatan Trait
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

trait BisaCetakDokumen
{
    public function cetakKartu(): string
    {
        return 'Status Kartu: Siap Dicetak Resmi';
    }
}

class MahasiswaLabel
{
    public function label(): string
    {
        return 'Mahasiswa UMMI';
    }
}

class MahasiswaRegulerLabel extends MahasiswaLabel
{
    // Menggunakan trait untuk menyisipkan kemampuan cetak (horizontal code reuse)
    use BisaCetakDokumen;

    /**
     * Memperluas method parent dengan tetap memanggil logika dasar parent
     */
    public function label(): string
    {
        return parent::label() . ' Kategori Reguler';
    }
}

$m = new MahasiswaRegulerLabel();
$outputLabel = $m->label();
$outputCetak = $m->cetakKartu();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 5 - parent:: & Trait | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Contoh 5 - parent:: & Trait"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 6.5 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Kombinasi parent:: dan Trait</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Membedakan pewarisan vertikal (single class inheritance via <code>extends</code> dan pemanggilan <code>parent::</code>) dengan penggunaan kode ulang horizontal (horizontal code reuse via <code>trait</code>).
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Implementasi Kode</h2>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs text-slate-700 leading-relaxed overflow-x-auto">
                    <pre>&lt;?php
trait BisaCetakDokumen {
    public function cetakKartu(): string {
        return 'Status Kartu: Siap Dicetak';
    }
}

class MahasiswaLabel {
    public function label(): string {
        return 'Mahasiswa UMMI';
    }
}

class MahasiswaRegulerLabel extends MahasiswaLabel {
    use BisaCetakDokumen; // Trait penyisip method

    public function label(): string {
        // Memanggil implementasi parent lalu menambah teks
        return parent::label() . ' Reguler';
    }
}</pre>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Evaluasi Program</h2>
                
                <div class="space-y-3">
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl">
                        <span class="text-xs font-semibold text-blue-900 block">Keluaran parent::label() + Ekstensi:</span>
                        <span class="text-base font-mono font-bold text-blue-900"><?php echo htmlspecialchars($outputLabel); ?></span>
                    </div>

                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <span class="text-xs font-semibold text-emerald-900 block">Keluaran Trait (cetakKartu()):</span>
                        <span class="text-base font-mono font-bold text-emerald-800"><?php echo htmlspecialchars($outputCetak); ?></span>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed space-y-2">
                    <h3 class="font-bold text-slate-800">Apakah Trait Sama dengan Multiple Inheritance?</h3>
                    <p>
                        <strong>Tidak.</strong> PHP adalah bahasa yang menganut <em>Single Class Inheritance</em>. Sebuah class hanya boleh memiliki satu superclass langsung pada deklarasi <code>extends</code>.
                    </p>
                    <p>
                        Trait berfungsi sebagai mekanisme *copy-paste* tingkat compiler untuk menyisipkan kumpulan method ke dalam class tanpa membentuk relasi hierarki keluarga (*is-a*).
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
