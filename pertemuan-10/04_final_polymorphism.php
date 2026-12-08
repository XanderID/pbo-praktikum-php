<?php
declare(strict_types=1);

/**
 * Eksperimen 4: Final dan Polymorphism (Termasuk Latihan Tambah Class Sapi)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Hewan
{
    final public function bernapas(): string
    {
        return "Hewan membutuhkan oksigen.";
    }

    public function suara(): string
    {
        return "Suara hewan.";
    }
}

class Kucing extends Hewan
{
    public function suara(): string
    {
        return "Meong!";
    }
}

class Anjing extends Hewan
{
    public function suara(): string
    {
        return "Guk guk!";
    }
}

class Ayam extends Hewan
{
    public function suara(): string
    {
        return "Kukuruyuk!";
    }
}

// Eksperimen Lanjutan: Tambahkan class Sapi dengan suara Moooo! tanpa mengubah fungsi tampilkan()
class Sapi extends Hewan
{
    public function suara(): string
    {
        return "Moooo!";
    }
}

function tampilkan(Hewan $objek): array
{
    return [
        'kelas' => get_class($objek),
        'bernapas' => $objek->bernapas(),
        'suara' => $objek->suara(),
    ];
}

$hasilDasar = [
    tampilkan(new Kucing()),
    tampilkan(new Anjing()),
    tampilkan(new Ayam()),
];

$hasilSapi = tampilkan(new Sapi());

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 4: FINAL DAN POLYMORPHISM                                " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    foreach ($hasilDasar as $row) {
        echo "[{$row['kelas']}]" . PHP_EOL;
        echo "  " . $row['bernapas'] . PHP_EOL;
        echo "  " . $row['suara'] . PHP_EOL;
        echo "----------------------------------------" . PHP_EOL;
    }
    echo "Eksperimen Lanjutan - Class Baru Sapi (tanpa ubah tampilkan()):" . PHP_EOL;
    echo "[{$hasilSapi['kelas']}]" . PHP_EOL;
    echo "  " . $hasilSapi['bernapas'] . PHP_EOL;
    echo "  " . $hasilSapi['suara'] . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    return;
}

if (file_exists(__DIR__ . '/../libs/bootstrap.php')) {
    require_once __DIR__ . '/../libs/bootstrap.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>04 - Final &amp; Polymorphism | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "04 - Final & Polymorphism"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 4 &bull; 04_final_polymorphism.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Sinergi Final Method dan Polymorphism</h1>
            <p class="text-blue-200 text-sm">Method <code>final bernapas()</code> menjaga perilaku dasar yang seragam, sementara <code>suara()</code> tetap polimorfis saat fungsi <code>tampilkan(Hewan $objek)</code> dipanggil.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach (array_merge($hasilDasar, [$hasilSapi]) as $idx => $item): ?>
                <div class="bg-white p-5 rounded-2xl border <?= $idx === 3 ? 'border-amber-300 ring-2 ring-amber-100' : 'border-slate-200'; ?> shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-blue-950 text-base"><?= htmlspecialchars($item['kelas']); ?></span>
                        <?php if ($idx === 3): ?>
                            <span class="text-xs font-bold bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full">Lanjutan</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-slate-600"><strong>final bernapas():</strong><br><?= htmlspecialchars($item['bernapas']); ?></p>
                    <p class="text-sm font-mono font-bold text-emerald-700">suara(): <?= htmlspecialchars($item['suara']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Analisis Open/Closed &amp; Polymorphism</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Fungsi <code>tampilkan(Hewan $objek)</code> menerima parameter bertipe parent class <code>Hewan</code>. Ketika class baru <code>Sapi extends Hewan</code> ditambahkan dengan override <code>suara()</code> mengembalikan <code>"Moooo!"</code>, fungsi <code>tampilkan()</code> langsung bekerja tanpa satu baris pun perubahan kode (Open/Closed Principle), sekaligus tetap menegakkan perilaku tetap <code>final bernapas()</code>.
            </p>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
