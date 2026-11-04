<?php
declare(strict_types=1);

// Contoh 1: Keyword extends dan Pewarisan Method Parent
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaDasar
{
    public function __construct(private string $nama) {}

    public function getNama(): string
    {
        return $this->nama;
    }
}

class MahasiswaRegulerSederhana extends MahasiswaDasar
{
    public function jenis(): string
    {
        return 'Reguler';
    }
}

// Objek child memanggil constructor parent secara implisit
$m = new MahasiswaRegulerSederhana('Andi Setiawan');
$output = $m->getNama() . ' - ' . $m->jenis();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 1 - Keyword extends | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Contoh 1 - Keyword extends"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 6.1 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Penggunaan Ulang Kode via extends</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Menunjukkan bagaimana subclass (child class) secara otomatis memperoleh method dan properti yang diwariskan dari superclass (parent class) tanpa perlu menulis ulang logika yang sama.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Struktur Kode Pewarisan</h2>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs text-slate-700 leading-relaxed overflow-x-auto">
                    <pre>&lt;?php
class MahasiswaDasar {
    public function __construct(private string $nama) {}
    public function getNama(): string { return $this-&gt;nama; }
}

class MahasiswaRegulerSederhana extends MahasiswaDasar {
    public function jenis(): string { return 'Reguler'; }
}

$m = new MahasiswaRegulerSederhana('Andi Setiawan');
echo $m-&gt;getNama() . ' - ' . $m-&gt;jenis();</pre>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi Nyata</h2>
                
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl space-y-2">
                    <span class="text-xs font-semibold text-emerald-900 block">Keluaran Browser:</span>
                    <span class="text-xl font-mono font-bold text-emerald-800"><?php echo htmlspecialchars($output); ?></span>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed space-y-2">
                    <h3 class="font-bold text-slate-800">Pembahasan Teknis:</h3>
                    <p>
                        Class <code>MahasiswaRegulerSederhana</code> tidak mendeklarasikan ulang method <code>getNama()</code> maupun constructor baru. PHP secara otomatis mewariskan constructor dan method publik milik parent <code>MahasiswaDasar</code>.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
