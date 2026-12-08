<?php
declare(strict_types=1);

/**
 * Dashboard Manajemen Pegawai Polimorfis & Eksplorasi Final / Friend
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Kelas         : Teknik Informatika 3C
 * Dosen Pengampu: Prajoko, M.Kom.
 * Institusi     : Universitas Muhammadiyah Sukabumi (UMMI)
 */

require_once __DIR__ . '/Pegawai.php';
require_once __DIR__ . '/PegawaiTetap.php';
require_once __DIR__ . '/PegawaiKontrak.php';
require_once __DIR__ . '/LaporanPegawai.php';
require_once __DIR__ . '/PegawaiRepository.php';
require_once __DIR__ . '/../libs/bootstrap.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

function pbo10_e(mixed $val): string
{
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$repo = new PegawaiRepository();
$laporan = new LaporanPegawai();

if (empty($_SESSION['pbo10_csrf'])) {
    $_SESSION['pbo10_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['pbo10_csrf'];

$flashMessage = $_SESSION['pbo10_flash'] ?? null;
unset($_SESSION['pbo10_flash']);

$sandboxOutcome = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrfToken, $token)) {
        $_SESSION['pbo10_flash'] = [
            'type' => 'error',
            'text' => 'Validasi CSRF token gagal. Permintaan dibatalkan demi keamanan sesi.'
        ];
        header('Location: index.php');
        exit;
    }

    $action = (string)($_POST['action'] ?? '');

    if ($action === 'create' || $action === 'update') {
        try {
            $nip = trim((string)($_POST['nip'] ?? ''));
            $nama = trim((string)($_POST['nama'] ?? ''));
            $jenis = trim((string)($_POST['jenis'] ?? 'tetap'));
            $gajiPokok = (int)($_POST['gaji_pokok'] ?? 0);

            if ($jenis === 'kontrak') {
                $bonusKontrak = (int)($_POST['bonus_kontrak'] ?? 0);
                $pegawai = new PegawaiKontrak($nip, $nama, $gajiPokok, $bonusKontrak);
            } else {
                $tunjanganTetap = (int)($_POST['tunjangan_tetap'] ?? 0);
                $pegawai = new PegawaiTetap($nip, $nama, $gajiPokok, $tunjanganTetap);
            }

            if ($action === 'create') {
                $repo->save($pegawai);
                $_SESSION['pbo10_flash'] = [
                    'type' => 'success',
                    'text' => "Pegawai [{$pegawai->getNip()} - {$pegawai->getNama()}] ({$pegawai->getJenis()}) berhasil ditambahkan."
                ];
            } else {
                $repo->update($pegawai);
                $_SESSION['pbo10_flash'] = [
                    'type' => 'success',
                    'text' => "Data pegawai [{$pegawai->getNip()}] berhasil diperbarui secara polimorfis."
                ];
            }
        } catch (\Throwable $e) {
            $_SESSION['pbo10_flash'] = [
                'type' => 'error',
                'text' => 'Operasi gagal: ' . $e->getMessage()
            ];
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'delete') {
        $nip = trim((string)($_POST['nip'] ?? ''));
        if ($repo->delete($nip)) {
            $_SESSION['pbo10_flash'] = [
                'type' => 'success',
                'text' => "Data pegawai [{$nip}] berhasil dihapus dari sesi."
            ];
        } else {
            $_SESSION['pbo10_flash'] = [
                'type' => 'error',
                'text' => "Pegawai dengan NIP [{$nip}] tidak ditemukan."
            ];
        }
        header('Location: index.php');
        exit;
    }

    if ($action === 'reset') {
        $repo->reset();
        $_SESSION['pbo10_flash'] = [
            'type' => 'success',
            'text' => 'Repositori pegawai di-reset ke data bawaan Modul 10 (P001 Andi, P002 Siti, P003 Budi).'
        ];
        header('Location: index.php');
        exit;
    }

    if ($action === 'run_sandbox') {
        $scenario = (string)($_POST['sandbox_scenario'] ?? 'access_friend_alt');
        $phpBin = escapeshellarg(PHP_BINARY);
        $pegawaiPath = addslashes(__DIR__ . '/Pegawai.php');
        $laporanPath = addslashes(__DIR__ . '/LaporanPegawai.php');

        if ($scenario === 'extend_final_class') {
            $code = "require_once '{$laporanPath}'; class LaporanCabang extends LaporanPegawai {}";
            $raw = (string)shell_exec($phpBin . ' -r ' . escapeshellarg($code) . ' 2>&1');
            $sandboxOutcome = [
                'status' => 'error_caught',
                'title' => 'Uji Mewariskan Final Class (LaporanPegawai)',
                'code' => "class LaporanCabang extends LaporanPegawai {}",
                'output' => trim($raw),
                'explanation' => 'PHP Engine menolak kompilasi pewarisan karena class LaporanPegawai ditandai keyword final. Struktur pelaporan tetap terlindungi dari modifikasi subclass.'
            ];
        } elseif ($scenario === 'override_final_method') {
            $code = "require_once '{$pegawaiPath}'; class PegawaiPalsu extends Pegawai { public function getNip(): string { return 'FAKE'; } }";
            $raw = (string)shell_exec($phpBin . ' -r ' . escapeshellarg($code) . ' 2>&1');
            $sandboxOutcome = [
                'status' => 'error_caught',
                'title' => 'Uji Override Final Method (Pegawai::getNip())',
                'code' => "class PegawaiPalsu extends Pegawai {\n    public function getNip(): string { return 'FAKE'; }\n}",
                'output' => trim($raw),
                'explanation' => 'Method final getNip() pada parent class Pegawai tidak boleh didefinisikan ulang oleh subclass manapun, menjamin integritas identitas NIP.'
            ];
        } elseif ($scenario === 'access_private_direct') {
            $sample = new PegawaiTetap('P001', 'Andi', 5000000, 1000000);
            try {
                /** @noinspection PhpUndefinedFieldInspection */
                $illegal = $sample->nama;
                $msg = 'Tidak terduga: ' . (string)$illegal;
            } catch (\Error $e) {
                $msg = get_class($e) . ': ' . $e->getMessage();
            }
            $sandboxOutcome = [
                'status' => 'error_caught',
                'title' => 'Uji Akses Langsung Property Private ($pgw->nama)',
                'code' => '$sample = new PegawaiTetap("P001", "Andi", 5000000, 1000000);' . "\n" . 'echo $sample->nama; // akses langsung dari luar class',
                'output' => $msg,
                'explanation' => 'Property private hanya dapat diakses dari dalam class Pegawai sendiri. Upaya akses langsung dari luar atau dari LaporanPegawai langsung diblokir PHP.'
            ];
        } else {
            $sample = new PegawaiTetap('P001', 'Andi', 5000000, 1000000);
            $ringkas = $laporan->formatRingkas($sample);
            $sandboxOutcome = [
                'status' => 'success',
                'title' => 'Uji Alternatif Friend via Public Getter (LaporanPegawai)',
                'code' => '$laporan = new LaporanPegawai();' . "\n" . 'echo $laporan->formatRingkas($pegawai); // via getNip(), getNama(), hitungGaji()',
                'output' => $ringkas,
                'explanation' => 'PHP tidak memiliki keyword friend seperti C++. LaporanPegawai membaca data private Pegawai melalui getter public. Ini bersifat terbuka untuk semua pemanggil objek, bukan akses eksklusif Friend.'
            ];
        }
    }
}

$editPegawai = null;
if (isset($_GET['edit'])) {
    $editPegawai = $repo->getByNip(trim((string)$_GET['edit']));
}

$allPegawai = $repo->getAll();
$totalPegawai = count($allPegawai);
$countTetap = 0;
$countKontrak = 0;
foreach ($allPegawai as $pgw) {
    if ($pgw instanceof PegawaiTetap) {
        $countTetap++;
    } elseif ($pgw instanceof PegawaiKontrak) {
        $countKontrak++;
    }
}
$totalPayroll = $laporan->hitungTotalGaji($allPegawai);

$lembarPengamatan = [
    ['Class biasa', 'extends mewariskan method parent dan child dapat meng-override perilaku; bila override dihapus, eksekusi fallback ke method parent.'],
    ['Final Class', 'final class Kendaraan tetap dapat diinstansiasi langsung (new Kendaraan()), namun tertutup terhadap pewarisan.'],
    ['Mewariskan Final Class', 'Fatal error: Class Mobil cannot extend final class Kendaraan.'],
    ['Memanggil Final Method', 'Method final public peraturan() pada parent diwariskan dan dapat dipanggil melalui objek child class (MahasiswaAktif).'],
    ['Override Final Method', 'Fatal error: Cannot override final method Mahasiswa::peraturan().'],
    ['Akses private langsung', 'Error: Cannot access private property Mahasiswa::$nilai saat properti private dibaca langsung dari luar class.'],
    ['Akses melalui getter', 'Public method getNama() & getNilai() memberi akses baca terkontrol tanpa membuka properti private ke modifikasi liar.'],
    ['Final dan Polymorphism', 'Method final (bernapas()) menjaga perilaku tetap, sementara method non-final (suara()) tetap polimorfis saat dipanggil via tipe parent Hewan.'],
    ['Menambahkan class Hewan baru', 'Class Sapi extends Hewan dapat langsung diterima fungsi tampilkan(Hewan $objek) tanpa mengubah kode fungsi tampilkan().'],
    ['Mewariskan LaporanMahasiswa', 'Fatal error: Class ... cannot extend final class LaporanMahasiswa karena deklarasi final pada LaporanMahasiswa.'],
];

$daftarEvaluasi = [
    ['Apa yang dimaksud Final?', 'Mekanisme pada PHP OOP untuk membatasi pewarisan class (final class) atau membatasi overriding method (final method).'],
    ['Apa perbedaan Final Class dan Final Method?', 'Final Class tidak dapat diwariskan sama sekali, sedangkan Final Method masih berada dalam class yang bisa diwariskan tetapi method tersebut tidak dapat di-override.'],
    ['Apakah Final Class dapat dibuat objeknya?', 'Ya. Selama class tersebut konkret (bukan abstract), final class tetap dapat diinstansiasi dengan keyword new.'],
    ['Apakah Final Method dapat dipanggil child class?', 'Ya, selama hak aksesnya public atau protected, child class dapat mewarisi dan memanggilnya tanpa mengubah isinya.'],
    ['Apa akibat mewariskan Final Class?', 'PHP menghasilkan Fatal error: Class ... cannot extend final class ... dan menghentikan eksekusi.'],
    ['Apa akibat override Final Method?', 'PHP menghasilkan Fatal error: Cannot override final method ... dan menghentikan eksekusi.'],
    ['Apa yang dimaksud Friend?', 'Hak akses khusus pada bahasa seperti C++ (keyword friend) yang mengizinkan fungsi atau class tertentu mengakses anggota private dan protected class lain.'],
    ['Apakah PHP memiliki keyword friend?', 'Tidak. PHP tidak menyediakan keyword friend seperti C++.'],
    ['Apa alternatif Friend dalam PHP?', 'Menggunakan public method seperti getter, setter tervalidasi, atau interface/operasi terkontrol. Namun ini bukan Friend sejati karena method public dapat dipanggil oleh kode manapun yang memiliki referensi objek.'],
    ['Apakah Final dapat digunakan bersama Polymorphism?', 'Ya. Method bertanda final menjaga aturan inti yang seragam di semua turunan, sedangkan method non-final tetap dapat di-override untuk menghasilkan perilaku polimorfis.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PBO Pertemuan 10 - Final and Friend dalam PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-7xl mx-auto space-y-8">

        <?php renderNavPertemuan("10", "Final and Friend dalam PHP"); ?>

        <!-- Flash Notification -->
        <?php if ($flashMessage): ?>
            <div class="p-4 rounded-xl border text-sm font-medium flex items-center justify-between <?= $flashMessage['type'] === 'success' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-red-50 text-red-900 border-red-300'; ?>">
                <span>[PEMBERITAHUAN] <?= pbo10_e($flashMessage['text']); ?></span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold underline ml-4">Tutup</button>
            </div>
        <?php endif; ?>

        <!-- Hero & Ringkasan Metrik -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="bg-blue-900 text-white px-3 py-1 rounded-full text-xs font-bold tracking-wide">
                            PERTEMUAN 10 &bull; FINAL &amp; FRIEND
                        </span>
                        <a href="demo_konsep.php" class="bg-emerald-700 hover:bg-emerald-800 text-white px-3 py-1 rounded-full text-xs font-semibold transition">
                            Konsol Uji Otomatis (12 Skenario)
                        </a>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-blue-950 tracking-tight">
                        Dashboard Manajemen Pegawai Polimorfis &amp; Eksplorasi Final / Friend
                    </h1>
                    <p class="text-sm text-slate-600 max-w-3xl">
                        Implementasi terintegrasi <strong>Final Class</strong> (<code class="text-blue-900 font-mono">LaporanPegawai</code>),
                        <strong>Final Method</strong> (<code class="text-blue-900 font-mono">Pegawai::getNip()</code>),
                        <strong>Encapsulation</strong>, <strong>Polymorphism</strong>, serta alternatif interaksi antar-class pengganti <em>Friend</em> pada PHP 8+.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200 shrink-0">
                    <div>
                        <span class="text-slate-500 block">Mahasiswa</span>
                        <strong class="text-slate-900">Muhamad Mulqi A. A. R.</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">NIM / Kelas</span>
                        <strong class="text-slate-900">2530521082 / TI 3C</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Dosen Pengampu</span>
                        <strong class="text-slate-900">Prajoko, M.Kom.</strong>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <span class="text-xs text-slate-500 font-medium block">Total Pegawai</span>
                    <span class="text-2xl font-extrabold text-slate-900"><?= $totalPegawai; ?></span>
                </div>
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-200">
                    <span class="text-xs text-blue-800 font-medium block">Pegawai Tetap</span>
                    <span class="text-2xl font-extrabold text-blue-950"><?= $countTetap; ?></span>
                </div>
                <div class="bg-amber-50 p-4 rounded-xl border border-amber-200">
                    <span class="text-xs text-amber-800 font-medium block">Pegawai Kontrak</span>
                    <span class="text-2xl font-extrabold text-amber-950"><?= $countKontrak; ?></span>
                </div>
                <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200">
                    <span class="text-xs text-emerald-800 font-medium block">Total Penggajian (Polimorfis)</span>
                    <span class="text-xl font-extrabold text-emerald-950">Rp<?= number_format($totalPayroll, 0, ',', '.'); ?></span>
                </div>
            </div>
        </section>

        <!-- Dua Kolom: Form CRUD Pegawai & Lab Interaktif Final/Friend -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Kolom Kiri: Form CRUD Pegawai -->
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-lg font-bold text-blue-950">
                            <?= $editPegawai ? 'Edit Data Pegawai' : 'Tambah Data Pegawai'; ?>
                        </h2>
                        <p class="text-xs text-slate-500">
                            <?= $editPegawai ? 'NIP bersifat immutable & final getNip() tidak dapat diubah' : 'Instansiasi PegawaiTetap atau PegawaiKontrak secara polimorfis'; ?>
                        </p>
                    </div>
                    <?php if ($editPegawai): ?>
                        <a href="index.php" class="text-xs font-semibold text-slate-600 hover:text-slate-900 underline">Batal Edit</a>
                    <?php endif; ?>
                </div>

                <form action="index.php" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= pbo10_e($csrfToken); ?>">
                    <input type="hidden" name="action" value="<?= $editPegawai ? 'update' : 'create'; ?>">

                    <div>
                        <label for="nip" class="block text-xs font-semibold text-slate-700 mb-1">NIP Pegawai (Identitas Final)</label>
                        <input type="text" id="nip" name="nip" required <?= $editPegawai ? 'readonly' : ''; ?>
                               value="<?= pbo10_e($editPegawai ? $editPegawai->getNip() : ''); ?>"
                               placeholder="Contoh: P004"
                               class="w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 <?= $editPegawai ? 'bg-slate-100 text-slate-600 border-slate-300 cursor-not-allowed' : 'bg-white border-slate-300'; ?>">
                    </div>

                    <div>
                        <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required
                               value="<?= pbo10_e($editPegawai ? $editPegawai->getNama() : ''); ?>"
                               placeholder="Contoh: Dewi Lestari"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white">
                    </div>

                    <div>
                        <label for="jenis" class="block text-xs font-semibold text-slate-700 mb-1">Status Kepegawaian (Subclass)</label>
                        <?php $currJenis = ($editPegawai instanceof PegawaiKontrak) ? 'kontrak' : 'tetap'; ?>
                        <select id="jenis" name="jenis" onchange="toggleJenisPegawai()"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white">
                            <option value="tetap" <?= $currJenis === 'tetap' ? 'selected' : ''; ?>>Pegawai Tetap (Class PegawaiTetap)</option>
                            <option value="kontrak" <?= $currJenis === 'kontrak' ? 'selected' : ''; ?>>Pegawai Kontrak (Class PegawaiKontrak)</option>
                        </select>
                    </div>

                    <div>
                        <label for="gaji_pokok" class="block text-xs font-semibold text-slate-700 mb-1">Gaji Pokok / Honor Dasar (Rp)</label>
                        <input type="number" id="gaji_pokok" name="gaji_pokok" min="0" step="100000" required
                               value="<?= pbo10_e((string)($editPegawai ? $editPegawai->getGajiPokok() : 5000000)); ?>"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white">
                    </div>

                    <div id="field_tetap" class="p-3 bg-blue-50 border border-blue-200 rounded-xl <?= $currJenis === 'tetap' ? '' : 'hidden'; ?>">
                        <label for="tunjangan_tetap" class="block text-xs font-semibold text-blue-900 mb-1">Tunjangan Tetap Bulanan (Rp)</label>
                        <input type="number" id="tunjangan_tetap" name="tunjangan_tetap" min="0" step="100000"
                               value="<?= pbo10_e((string)($editPegawai instanceof PegawaiTetap ? $editPegawai->getTunjanganTetap() : 1000000)); ?>"
                               class="w-full px-3 py-2 text-sm border border-blue-300 rounded-lg bg-white">
                    </div>

                    <div id="field_kontrak" class="p-3 bg-amber-50 border border-amber-200 rounded-xl <?= $currJenis === 'kontrak' ? '' : 'hidden'; ?>">
                        <label for="bonus_kontrak" class="block text-xs font-semibold text-amber-900 mb-1">Bonus Proyek Kontrak (Rp)</label>
                        <input type="number" id="bonus_kontrak" name="bonus_kontrak" min="0" step="100000"
                               value="<?= pbo10_e((string)($editPegawai instanceof PegawaiKontrak ? $editPegawai->getBonusKontrak() : 500000)); ?>"
                               class="w-full px-3 py-2 text-sm border border-amber-300 rounded-lg bg-white">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-sm font-bold rounded-xl transition shadow-sm">
                        <?= $editPegawai ? 'Simpan Perubahan Pegawai' : 'Tambah Pegawai ke Repositori'; ?>
                    </button>
                </form>
            </div>

            <!-- Kolom Kanan: Final & Friend Sandbox -->
            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="pb-4 border-b border-slate-100">
                        <span class="inline-block px-2.5 py-0.5 bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-md text-xs font-bold uppercase mb-1">
                            LABORATORIUM EKSPERIMEN TERISOLASI
                        </span>
                        <h2 class="text-lg font-bold text-blue-950">Sandbox Pengujian Final &amp; Private Access</h2>
                        <p class="text-xs text-slate-500">
                            Uji langsung pembatasan pewarisan <code>final class</code>, <code>final method</code>, hak akses <code>private</code>, serta mekanisme getter pengganti <code>friend</code> pada PHP 8+.
                        </p>
                    </div>

                    <form action="index.php" method="POST" class="space-y-3">
                        <input type="hidden" name="csrf_token" value="<?= pbo10_e($csrfToken); ?>">
                        <input type="hidden" name="action" value="run_sandbox">

                        <label for="sandbox_scenario" class="block text-xs font-semibold text-slate-700">Pilih Skenario Eksperimen PHP Engine:</label>
                        <select id="sandbox_scenario" name="sandbox_scenario" class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-lg bg-white">
                            <option value="access_friend_alt">1. Alternatif Friend: LaporanPegawai memanggil Public Getter (Sukses)</option>
                            <option value="extend_final_class">2. Pelanggaran Final Class: class LaporanCabang extends LaporanPegawai (Fatal Error)</option>
                            <option value="override_final_method">3. Pelanggaran Final Method: Override Pegawai::getNip() (Fatal Error)</option>
                            <option value="access_private_direct">4. Pelanggaran Encapsulation: Akses langsung $pgw->nama (Error)</option>
                        </select>

                        <button type="submit" class="w-full py-2.5 bg-indigo-900 hover:bg-indigo-950 text-white text-sm font-bold rounded-xl transition">
                            Jalankan Simulasi di PHP Runtime
                        </button>
                    </form>

                    <?php if ($sandboxOutcome): ?>
                        <div class="p-4 rounded-xl border space-y-2 <?= $sandboxOutcome['status'] === 'success' ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300'; ?>">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase <?= $sandboxOutcome['status'] === 'success' ? 'text-emerald-900' : 'text-rose-900'; ?>">
                                    <?= pbo10_e($sandboxOutcome['title']); ?>
                                </span>
                                <span class="text-xs font-bold px-2 py-0.5 rounded <?= $sandboxOutcome['status'] === 'success' ? 'bg-emerald-200 text-emerald-900' : 'bg-rose-200 text-rose-900'; ?>">
                                    <?= $sandboxOutcome['status'] === 'success' ? 'BERHASIL' : 'TERBLOKIR'; ?>
                                </span>
                            </div>
                            <pre class="bg-slate-900 text-slate-100 text-xs p-3 rounded-lg overflow-x-auto font-mono"><?= pbo10_e($sandboxOutcome['code']); ?></pre>
                            <div class="bg-white/80 p-2.5 rounded-lg border border-slate-200 font-mono text-xs text-slate-900 break-words">
                                <strong>Output Runtime:</strong> <?= pbo10_e($sandboxOutcome['output']); ?>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed">
                                <?= pbo10_e($sandboxOutcome['explanation']); ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-2">
                            <strong class="text-slate-800 block">Catatan Teknis PHP vs C++:</strong>
                            <p>
                                Di C++, keyword <code>friend</code> memberi akses eksklusif kepada class atau fungsi tertentu untuk membaca anggota <code>private</code>/<code>protected</code>.
                                PHP tidak memiliki keyword <code>friend</code>; sebagai gantinya, interaksi antar-class dilakukan melalui <strong>public method (getter)</strong> yang tetap menghormati enkapsulasi, namun terbuka bagi siapa saja yang memegang referensi objek.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Proteksi Kontrak: <code>final class</code> &amp; <code>final function</code></span>
                    <span class="font-mono text-blue-900">PHP <?= pbo10_e($phpVersion); ?></span>
                </div>
            </div>
        </section>

        <!-- Tabel Data Pegawai (Dirender oleh final class LaporanPegawai) -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-blue-950">
                        Daftar Kompensasi Pegawai (Dirender oleh <code>final class LaporanPegawai</code>)
                    </h2>
                    <p class="text-xs text-slate-600">
                        Method <code>tampilkanArray(Pegawai $pgw)</code> memanfaatkan polymorphism untuk memanggil <code>hitungGaji()</code> sesuai subclass riil dan getter public untuk membaca properti private.
                    </p>
                </div>
                <form action="index.php" method="POST" onsubmit="return confirm('Reset data pegawai ke sampel bawaan Modul 10?')">
                    <input type="hidden" name="csrf_token" value="<?= pbo10_e($csrfToken); ?>">
                    <input type="hidden" name="action" value="reset">
                    <button type="submit" class="px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg transition">
                        Reset Data Bawaan
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">NIP (final getNip)</th>
                            <th class="px-4 py-3 font-semibold">Nama (getNama)</th>
                            <th class="px-4 py-3 font-semibold">Jenis</th>
                            <th class="px-4 py-3 font-semibold">Rincian Komponen</th>
                            <th class="px-4 py-3 font-semibold">Gaji (hitungGaji)</th>
                            <th class="px-4 py-3 font-semibold">Format Laporan</th>
                            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($allPegawai)): ?>
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada data pegawai. Silakan tambah data atau klik Reset Data Bawaan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($allPegawai as $pgw): ?>
                                <?php $row = $laporan->tampilkanArray($pgw); ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900"><?= pbo10_e($row['nip']); ?></td>
                                    <td class="px-4 py-3 font-semibold text-slate-900"><?= pbo10_e($row['nama']); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border <?= $row['jenis'] === 'Tetap' ? 'bg-blue-100 text-blue-900 border-blue-200' : 'bg-amber-100 text-amber-900 border-amber-200'; ?>">
                                            <?= pbo10_e($row['jenis']); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600"><?= pbo10_e($row['rincian']); ?></td>
                                    <td class="px-4 py-3 font-mono font-bold text-emerald-800 text-xs"><?= pbo10_e($row['gaji_formatted']); ?></td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-600 bg-slate-50"><?= pbo10_e($laporan->formatRingkas($pgw)); ?></td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <a href="index.php?edit=<?= urlencode($row['nip']); ?>" class="text-xs font-semibold text-blue-700 hover:text-blue-900 underline">Edit</a>
                                        <span class="text-slate-300 mx-1">|</span>
                                        <form action="index.php" method="POST" class="inline" onsubmit="return confirm('Hapus pegawai <?= pbo10_e($row['nama']); ?>?')">
                                            <input type="hidden" name="csrf_token" value="<?= pbo10_e($csrfToken); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="nip" value="<?= pbo10_e($row['nip']); ?>">
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Daftar 8 Berkas Eksperimen & Tugas Mandiri -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div>
                <h2 class="text-base font-bold text-blue-950">Daftar Berkas Eksperimen &amp; Tugas Mandiri Pertemuan 10</h2>
                <p class="text-xs text-slate-500">Setiap berkas eksperimen (01 - 08) berdiri sendiri agar deklarasi ulang nama class seperti <code>Kendaraan</code> dan <code>Mahasiswa</code> tidak saling bertabrakan.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                <a href="01_class_biasa.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">01_class_biasa.php</strong>
                    <span class="text-slate-600">Eksperimen 1: Inheritance &amp; Overriding (Kendaraan &rarr; Mobil)</span>
                </a>
                <a href="02_final_class.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">02_final_class.php</strong>
                    <span class="text-slate-600">Eksperimen 2: Pembatasan Inheritance via final class</span>
                </a>
                <a href="03_final_method.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">03_final_method.php</strong>
                    <span class="text-slate-600">Eksperimen 3: Pembatasan Overriding via final method</span>
                </a>
                <a href="04_final_polymorphism.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">04_final_polymorphism.php</strong>
                    <span class="text-slate-600">Eksperimen 4: Sinergi Final Method &amp; Polymorphism (+ Sapi)</span>
                </a>
                <a href="05_private_access.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">05_private_access.php</strong>
                    <span class="text-slate-600">Eksperimen 5: Pembatasan Akses Property Private &amp; Getter</span>
                </a>
                <a href="06_friend_alternatif.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">06_friend_alternatif.php</strong>
                    <span class="text-slate-600">Eksperimen 6: Alternatif Friend dalam PHP (Dosen &rarr; Mahasiswa)</span>
                </a>
                <a href="07_integrasi_mahasiswa.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">07_integrasi_mahasiswa.php</strong>
                    <span class="text-slate-600">Eksperimen 7: Integrasi Lengkap Data UKT Mahasiswa</span>
                </a>
                <a href="08_tugas_pegawai.php" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 bg-slate-50 transition block">
                    <strong class="text-blue-900 block font-mono">08_tugas_pegawai.php</strong>
                    <span class="text-slate-600">Tugas Mandiri: Hierarki Pegawai &amp; LaporanPegawai Final</span>
                </a>
                <a href="demo_konsep.php" class="p-3.5 rounded-xl border border-emerald-300 hover:border-emerald-500 bg-emerald-50 transition block">
                    <strong class="text-emerald-900 block font-mono">demo_konsep.php</strong>
                    <span class="text-emerald-800">Runner Pengujian Otomatis 12 Skenario (CLI &amp; Web)</span>
                </a>
            </div>
        </section>

        <!-- Lembar Pengamatan & Evaluasi -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-slate-50 border-b border-slate-200">
                    <h2 class="text-base font-bold text-blue-950">Lembar Pengamatan Praktikum (10 Eksperimen)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 text-slate-600 uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2.5">Eksperimen</th>
                                <th class="px-4 py-2.5">Hasil Pengamatan / Kesimpulan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($lembarPengamatan as [$exp, $kesimpulan]): ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2.5 font-semibold text-blue-950 whitespace-nowrap"><?= pbo10_e($exp); ?></td>
                                    <td class="px-4 py-2.5 text-slate-600"><?= pbo10_e($kesimpulan); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h2 class="text-base font-bold text-blue-950 border-b border-slate-100 pb-3">Evaluasi Pemahaman &amp; Jawaban (10 Soal)</h2>
                <div class="space-y-3 text-xs max-h-[520px] overflow-y-auto pr-2">
                    <?php foreach ($daftarEvaluasi as $i => [$tanya, $jawab]): ?>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                            <p class="font-bold text-blue-950"><?= ($i + 1) . '. ' . pbo10_e($tanya); ?></p>
                            <p class="text-slate-700 leading-relaxed"><strong>Jawaban:</strong> <?= pbo10_e($jawab); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php renderFooterLaboratorium(); ?>
    </div>

    <script>
        function toggleJenisPegawai() {
            const jenis = document.getElementById('jenis').value;
            const fieldTetap = document.getElementById('field_tetap');
            const fieldKontrak = document.getElementById('field_kontrak');

            if (jenis === 'kontrak') {
                fieldTetap.classList.add('hidden');
                fieldKontrak.classList.remove('hidden');
            } else {
                fieldTetap.classList.remove('hidden');
                fieldKontrak.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
