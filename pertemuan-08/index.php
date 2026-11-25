<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/RegularStudent.php';
require_once __DIR__ . '/ScholarshipStudent.php';
require_once __DIR__ . '/InternationalStudent.php';
require_once __DIR__ . '/StudentPresenter.php';
require_once __DIR__ . '/StudentRepository.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

// Inisialisasi Repositori dan Presenter
$repo = new StudentRepository();
$presenter = new StudentPresenter();

// Inisialisasi CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

$playgroundResult = null;
$playgroundError = null;

// Routing Request Penanganan Aksi POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Validasi CSRF Token gagal. Permintaan ditolak.'];
        header('Location: index.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    // 1. Simpan Data Mahasiswa Baru
    if ($action === 'create') {
        try {
            $id = trim($_POST['id'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $baseFee = (float)($_POST['base_fee'] ?? 0);
            $type = $_POST['type'] ?? 'reguler';

            if ($id === '' || $name === '') {
                throw new InvalidArgumentException('ID dan Nama Mahasiswa wajib diisi.');
            }

            $newStudent = match ($type) {
                'beasiswa' => new ScholarshipStudent(
                    $id,
                    $name,
                    $baseFee,
                    (float)($_POST['discount_percent'] ?? 0)
                ),
                'internasional' => new InternationalStudent(
                    $id,
                    $name,
                    $baseFee,
                    trim($_POST['country'] ?? 'Internasional'),
                    (float)($_POST['visa_fee'] ?? 1500000),
                    (float)($_POST['exchange_rate'] ?? 1.0)
                ),
                default => new RegularStudent($id, $name, $baseFee)
            };

            $repo->save($newStudent);
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => "Data mahasiswa [{$id} - {$name}] berhasil ditambahkan ke repositori polimorfis."
            ];
        } catch (\Throwable $e) {
            $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Gagal menambah data: ' . $e->getMessage()];
        }
        header('Location: index.php');
        exit;
    }

    // 2. Perbarui Data Mahasiswa
    if ($action === 'update') {
        try {
            $id = trim($_POST['id'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $baseFee = (float)($_POST['base_fee'] ?? 0);
            $type = $_POST['type'] ?? 'reguler';

            $updatedStudent = match ($type) {
                'beasiswa' => new ScholarshipStudent(
                    $id,
                    $name,
                    $baseFee,
                    (float)($_POST['discount_percent'] ?? 0)
                ),
                'internasional' => new InternationalStudent(
                    $id,
                    $name,
                    $baseFee,
                    trim($_POST['country'] ?? 'Internasional'),
                    (float)($_POST['visa_fee'] ?? 1500000),
                    (float)($_POST['exchange_rate'] ?? 1.0)
                ),
                default => new RegularStudent($id, $name, $baseFee)
            };

            $repo->update($updatedStudent);
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => "Data mahasiswa [{$id}] berhasil diperbarui secara polimorfis."
            ];
        } catch (\Throwable $e) {
            $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Gagal memperbarui data: ' . $e->getMessage()];
        }
        header('Location: index.php');
        exit;
    }

    // 3. Hapus Data Mahasiswa
    if ($action === 'delete') {
        $id = trim($_POST['id'] ?? '');
        if ($repo->delete($id)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => "Data mahasiswa [{$id}] berhasil dihapus dari sesi."];
        } else {
            $_SESSION['flash_message'] = ['type' => 'error', 'text' => "Mahasiswa dengan ID [{$id}] tidak ditemukan."];
        }
        header('Location: index.php');
        exit;
    }

    // 4. Reset Data ke Nilai Bawaan
    if ($action === 'reset') {
        $repo->reset();
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Repositori mahasiswa berhasil di-reset ke data sampel awal.'];
        header('Location: index.php');
        exit;
    }

    // 5. Uji Live Playground Presenter __call()
    if ($action === 'test_presenter') {
        $methodName = trim($_POST['method_name'] ?? 'showData');
        $paramCount = (int)($_POST['param_count'] ?? 1);
        $arg1 = trim($_POST['arg1'] ?? '');
        $arg2 = trim($_POST['arg2'] ?? '');
        $arg3 = trim($_POST['arg3'] ?? '');

        try {
            $args = [];
            if ($paramCount === 1) {
                $args = [$arg1];
            } elseif ($paramCount === 2) {
                $args = [$arg1, $arg2];
            } elseif ($paramCount === 3) {
                $args = [$arg1, $arg2, $arg3];
            } elseif ($paramCount === 0) {
                $args = []; // Kasus uji negatif 0 argumen
            }

            // Pemanggilan dinamis yang akan ditangkap oleh __call()
            $playgroundResult = $presenter->$methodName(...$args);
        } catch (\Throwable $e) {
            $playgroundError = get_class($e) . ': ' . $e->getMessage();
        }
    }
}

// Mode Edit jika terdapat query ?edit=ID
$editStudent = null;
if (isset($_GET['edit'])) {
    $editStudent = $repo->getById(trim($_GET['edit']));
}

$allStudents = $repo->getAll();

// Kalkulasi Metrik Statistik
$countTotal = count($allStudents);
$countRegular = 0;
$countScholarship = 0;
$countInternational = 0;
$totalRevenue = 0.0;

foreach ($allStudents as $st) {
    $cat = $st->getCategory();
    if ($cat === 'Reguler') $countRegular++;
    if ($cat === 'Beasiswa') $countScholarship++;
    if ($cat === 'Internasional') $countInternational++;
    $totalRevenue += $st->calculateFee();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PBO Pertemuan 08 - Overloading dan Overriding</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <!-- Top Navigation Header -->
    <header class="bg-blue-900 border-b border-blue-950 text-white shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-800 border border-blue-700 flex items-center justify-center font-bold text-lg text-blue-200">
                    P8
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-white leading-tight">
                        Praktikum Pemrograman Berorientasi Objek
                    </h1>
                    <p class="text-xs text-blue-200">
                        Modul 08: Overloading Dinamis (__call) &amp; Overriding Polimorfis | PHP 8+
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="demo_konsep.php" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold bg-emerald-700 hover:bg-emerald-600 text-white rounded-md transition-colors shadow-xs">
                    Konsol 10 Skenario Uji
                </a>
                <a href="../index.php" class="inline-flex items-center px-3 py-1.5 text-xs font-medium bg-blue-800 hover:bg-blue-700 text-blue-100 rounded-md transition-colors border border-blue-700">
                    Portal Modul PBO
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Flash Message Notification -->
        <?php if ($flashMessage): ?>
            <div class="p-4 rounded-lg border text-sm font-medium flex items-center justify-between <?= $flashMessage['type'] === 'success' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-red-50 text-red-900 border-red-300'; ?>">
                <span>[PEMBERITAHUAN] <?= htmlspecialchars($flashMessage['text']); ?></span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-bold underline ml-4">Tutup</button>
            </div>
        <?php endif; ?>

        <!-- Identitas Akademik Mahasiswa -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                        UNIVERSITAS MUHAMMADIYAH SUKABUMI &bull; FAKULTAS SAINS DAN TEKNOLOGI
                    </span>
                    <h2 class="text-xl font-bold text-blue-950">
                        Dashboard Manajemen Mahasiswa &amp; Eksplorasi Overloading / Overriding
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Implementasi arsitektur pewarisan kelas polimorfis, pembuktian dynamic dispatch, serta presentasi berbasis magic method.
                    </p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs bg-slate-50 p-3 rounded-lg border border-slate-200">
                    <div>
                        <span class="text-slate-500 block">Mahasiswa</span>
                        <strong class="text-slate-800">Muhamad Mulqi A. A. R.</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">NIM / Kelas</span>
                        <strong class="text-slate-800">2530521082 / TI 3C</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Dosen Pengampu</span>
                        <strong class="text-slate-800">Prajoko, M.Kom.</strong>
                    </div>
                </div>
            </div>

            <!-- Kartu Metrik Ringkasan -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                    <span class="text-xs text-slate-500 font-medium block">Total Mahasiswa</span>
                    <span class="text-2xl font-bold text-slate-900"><?= $countTotal; ?></span>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                    <span class="text-xs text-blue-700 font-medium block">Jalur Reguler</span>
                    <span class="text-2xl font-bold text-blue-900"><?= $countRegular; ?></span>
                </div>
                <div class="bg-emerald-50 p-4 rounded-lg border border-emerald-200">
                    <span class="text-xs text-emerald-700 font-medium block">Jalur Beasiswa</span>
                    <span class="text-2xl font-bold text-emerald-900"><?= $countScholarship; ?></span>
                </div>
                <div class="bg-amber-50 p-4 rounded-lg border border-amber-200">
                    <span class="text-xs text-amber-700 font-medium block">Internasional</span>
                    <span class="text-2xl font-bold text-amber-900"><?= $countInternational; ?></span>
                </div>
                <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200 col-span-2 sm:col-span-1">
                    <span class="text-xs text-indigo-700 font-medium block">Total Biaya Kuliah</span>
                    <span class="text-lg font-bold text-indigo-950">Rp<?= number_format($totalRevenue, 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <!-- Layout 2 Kolom: Form Input Mahasiswa & Playground __call() -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Kolom Kiri: Form CRUD Mahasiswa -->
            <div class="lg:col-span-6 bg-white rounded-xl shadow-xs border border-slate-200 p-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                    <div>
                        <h3 class="text-base font-bold text-blue-950">
                            <?= $editStudent ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Polimorfis'; ?>
                        </h3>
                        <p class="text-xs text-slate-500">
                            <?= $editStudent ? 'Memperbarui objek student pada memori sesi' : 'Menambahkan instansiasi child class konkret'; ?>
                        </p>
                    </div>
                    <?php if ($editStudent): ?>
                        <a href="index.php" class="text-xs text-slate-600 hover:text-slate-900 underline font-medium">Batal Edit</a>
                    <?php endif; ?>
                </div>

                <form action="index.php" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken); ?>">
                    <input type="hidden" name="action" value="<?= $editStudent ? 'update' : 'create'; ?>">

                    <div>
                        <label for="id" class="block text-xs font-semibold text-slate-700 mb-1">ID Mahasiswa (NIM)</label>
                        <input type="text" id="id" name="id" required <?= $editStudent ? 'readonly' : ''; ?>
                               value="<?= htmlspecialchars($editStudent ? $editStudent->getId() : ''); ?>"
                               class="w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 <?= $editStudent ? 'bg-slate-100 text-slate-600 border-slate-300 cursor-not-allowed' : 'bg-white border-slate-300'; ?>"
                               placeholder="Contoh: M04">
                    </div>

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Mahasiswa</label>
                        <input type="text" id="name" name="name" required
                               value="<?= htmlspecialchars($editStudent ? $editStudent->getName() : ''); ?>"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white"
                               placeholder="Contoh: Ahmad Dahlan">
                    </div>

                    <div>
                        <label for="base_fee" class="block text-xs font-semibold text-slate-700 mb-1">Biaya Dasar Kuliah (Base Fee Rp)</label>
                        <input type="number" id="base_fee" name="base_fee" step="100000" min="0" required
                               value="<?= htmlspecialchars((string)($editStudent ? $editStudent->getBaseFee() : 5000000)); ?>"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white">
                    </div>

                    <div>
                        <label for="type" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Mahasiswa (Pewarisan Subclass)</label>
                        <select id="type" name="type" onchange="toggleTypeFields()"
                                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-800 bg-white">
                            <?php
                            $currType = 'reguler';
                            if ($editStudent instanceof ScholarshipStudent) $currType = 'beasiswa';
                            if ($editStudent instanceof InternationalStudent) $currType = 'internasional';
                            ?>
                            <option value="reguler" <?= $currType === 'reguler' ? 'selected' : ''; ?>>Mahasiswa Reguler (Class RegularStudent)</option>
                            <option value="beasiswa" <?= $currType === 'beasiswa' ? 'selected' : ''; ?>>Penerima Beasiswa (Class ScholarshipStudent)</option>
                            <option value="internasional" <?= $currType === 'internasional' ? 'selected' : ''; ?>>Mahasiswa Internasional (Class InternationalStudent)</option>
                        </select>
                    </div>

                    <!-- Input Khusus Beasiswa -->
                    <div id="field_beasiswa" class="p-3 bg-emerald-50 rounded-lg border border-emerald-200 <?= $currType === 'beasiswa' ? '' : 'hidden'; ?>">
                        <label for="discount_percent" class="block text-xs font-semibold text-emerald-900 mb-1">Diskon Beasiswa (%)</label>
                        <input type="number" id="discount_percent" name="discount_percent" min="0" max="100" step="5"
                               value="<?= htmlspecialchars((string)($editStudent instanceof ScholarshipStudent ? $editStudent->getDiscountPercent() : 40)); ?>"
                               class="w-full px-3 py-2 text-sm border border-emerald-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-700 bg-white"
                               placeholder="Rentang 0 - 100%">
                        <span class="text-2xs text-emerald-700 mt-1 block">Validasi defensif constructor menolak nilai &lt; 0 atau &gt; 100%.</span>
                    </div>

                    <!-- Input Khusus Internasional -->
                    <div id="field_internasional" class="p-3 bg-amber-50 rounded-lg border border-amber-200 space-y-3 <?= $currType === 'internasional' ? '' : 'hidden'; ?>">
                        <div>
                            <label for="country" class="block text-xs font-semibold text-amber-900 mb-1">Negara Asal</label>
                            <input type="text" id="country" name="country"
                                   value="<?= htmlspecialchars($editStudent instanceof InternationalStudent ? $editStudent->getCountryOfOrigin() : 'Jepang'); ?>"
                                   class="w-full px-3 py-2 text-sm border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-700 bg-white"
                                   placeholder="Contoh: Jepang, Jerman, Malaysia">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="visa_fee" class="block text-xs font-semibold text-amber-900 mb-1">Biaya Visa (Rp)</label>
                                <input type="number" id="visa_fee" name="visa_fee" min="0" step="100000"
                                       value="<?= htmlspecialchars((string)($editStudent instanceof InternationalStudent ? $editStudent->getVisaFee() : 1500000)); ?>"
                                       class="w-full px-3 py-2 text-sm border border-amber-300 rounded-lg bg-white">
                            </div>
                            <div>
                                <label for="exchange_rate" class="block text-xs font-semibold text-amber-900 mb-1">Faktor Kurs / Surcharge</label>
                                <input type="number" id="exchange_rate" name="exchange_rate" min="0.1" step="0.1"
                                       value="<?= htmlspecialchars((string)($editStudent instanceof InternationalStudent ? $editStudent->getExchangeRate() : 1.0)); ?>"
                                       class="w-full px-3 py-2 text-sm border border-amber-300 rounded-lg bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-between">
                        <button type="submit" class="px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold rounded-lg shadow-xs transition-colors">
                            <?= $editStudent ? 'Simpan Perubahan' : 'Tambah Mahasiswa'; ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kolom Kanan: Live Playground Magic Method __call() -->
            <div class="lg:col-span-6 bg-white rounded-xl shadow-xs border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    <div class="pb-4 border-b border-slate-100 mb-4">
                        <span class="inline-block px-2.5 py-0.5 bg-indigo-50 text-indigo-900 border border-indigo-200 rounded-md text-2xs font-bold uppercase mb-1">
                            OVERLOADING DEMO &bull; MAGIC METHOD __call()
                        </span>
                        <h3 class="text-base font-bold text-blue-950">Live Playground: StudentPresenter</h3>
                        <p class="text-xs text-slate-500">
                            Uji pemanggilan dinamis method showData() dengan variasi 1, 2, atau 3 argumen string, serta uji penanganan exception.
                        </p>
                    </div>

                    <form action="index.php" method="POST" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="action" value="test_presenter">

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Method</label>
                                <select name="method_name" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                    <option value="showData">showData() [Didukung]</option>
                                    <option value="renderProfile">renderProfile() [Uji BadMethodCall]</option>
                                    <option value="cetakData">cetakData() [Uji BadMethodCall]</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Argumen</label>
                                <select name="param_count" id="param_count" onchange="togglePresenterInputs()" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                    <option value="1">1 Argumen (Nama)</option>
                                    <option value="2">2 Argumen (ID, Nama)</option>
                                    <option value="3" selected>3 Argumen (ID, Nama, Major - Tugas 2)</option>
                                    <option value="0">0 Argumen (Uji InvalidArgumentException)</option>
                                </select>
                            </div>
                        </div>

                        <div id="p_arg1">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Argumen 1 (ID atau Nama)</label>
                            <input type="text" name="arg1" value="2530521082" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        </div>

                        <div id="p_arg2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Argumen 2 (Nama)</label>
                            <input type="text" name="arg2" value="Muhamad Mulqi" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        </div>

                        <div id="p_arg3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Argumen 3 (Major / Program Studi)</label>
                            <input type="text" name="arg3" value="Teknik Informatika" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        </div>

                        <button type="submit" class="w-full py-2 bg-indigo-900 hover:bg-indigo-800 text-white text-sm font-semibold rounded-lg transition-colors">
                            Jalankan Pemanggilan Method via __call()
                        </button>
                    </form>

                    <!-- Kotak Hasil Uji Playground -->
                    <?php if ($playgroundResult !== null): ?>
                        <div class="mt-4 p-4 rounded-lg bg-emerald-50 border border-emerald-300">
                            <span class="text-xs font-bold text-emerald-800 block uppercase">[BERHASIL DIEKSEKUSI]</span>
                            <div class="font-mono text-sm text-emerald-950 font-bold mt-1">
                                <?= htmlspecialchars($playgroundResult); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($playgroundError !== null): ?>
                        <div class="mt-4 p-4 rounded-lg bg-red-50 border border-red-300">
                            <span class="text-xs font-bold text-red-800 block uppercase">[EXCEPTION TERTANGKAP OLEH PRESENTER]</span>
                            <div class="font-mono text-xs text-red-900 mt-1">
                                <?= htmlspecialchars($playgroundError); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Mekanisme: Dynamic Call Interception</span>
                    <span class="font-mono text-blue-900">PHP 8+ Magic Method</span>
                </div>
            </div>
        </div>

        <!-- Tabel Koleksi Mahasiswa Polimorfis -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50">
                <div>
                    <h3 class="text-base font-bold text-blue-950">
                        Koleksi Mahasiswa Polimorfis (StudentRepository)
                    </h3>
                    <p class="text-xs text-slate-600">
                        Method calculateFee() dan summary() dieksekusi secara dinamis sesuai tipe objek riil tanpa bantuan percabangan tipe.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <form action="index.php" method="POST" onsubmit="return confirm('Kembalikan data ke kondisi awal?')">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="action" value="reset">
                        <button type="submit" class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg transition-colors">
                            Reset Sample Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Nama Mahasiswa</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Biaya Dasar</th>
                            <th class="px-4 py-3 font-semibold">Biaya Akhir (Overriding)</th>
                            <th class="px-4 py-3 font-semibold">Output summary()</th>
                            <th class="px-4 py-3 font-semibold">Presenter (__call)</th>
                            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($allStudents)): ?>
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-slate-500 text-sm">
                                    Belum ada data mahasiswa pada repositori. Silakan tambah data baru atau reset data bawaan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($allStudents as $student): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900">
                                        <?= htmlspecialchars($student->getId()); ?>
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        <?= htmlspecialchars($student->getName()); ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php
                                        $cat = $student->getCategory();
                                        $badgeColor = match ($cat) {
                                            'Reguler' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'Beasiswa' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            'Internasional' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            default => 'bg-slate-100 text-slate-800 border-slate-200'
                                        };
                                        ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border <?= $badgeColor; ?>">
                                            <?= htmlspecialchars($cat); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 font-mono text-xs">
                                        Rp<?= number_format($student->getBaseFee(), 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold text-blue-950 text-xs">
                                        Rp<?= number_format($student->calculateFee(), 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 text-xs font-mono">
                                        <?= htmlspecialchars($student->summary()); ?>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 text-xs font-mono bg-slate-50">
                                        <?= htmlspecialchars($presenter->showData($student->getId(), $student->getName())); ?>
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="index.php?edit=<?= urlencode($student->getId()); ?>" class="text-xs font-medium text-blue-700 hover:text-blue-900 underline">
                                                Edit
                                            </a>
                                            <span class="text-slate-300">|</span>
                                            <form action="index.php" method="POST" onsubmit="return confirm('Hapus mahasiswa <?= htmlspecialchars($student->getName()); ?>?')" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars($student->getId()); ?>">
                                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800 underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kartu Akses Modul & Berkas Latihan -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-6">
            <h3 class="text-base font-bold text-blue-950 mb-3">Daftar Berkas Praktikum &amp; Modul Terkait</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                <a href="contoh1.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">contoh1.php</strong>
                    <span class="text-slate-500">Analisis Java, C++, dan PHP</span>
                </a>
                <a href="contoh2.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">contoh2.php</strong>
                    <span class="text-slate-500">Variadic Parameter (...$numbers)</span>
                </a>
                <a href="contoh3.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">contoh3.php</strong>
                    <span class="text-slate-500">Overloading Magic Method __call()</span>
                </a>
                <a href="contoh4.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">contoh4.php</strong>
                    <span class="text-slate-500">Overriding, parent::, &amp; Polimorfisme</span>
                </a>
                <a href="contoh5.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">contoh5.php</strong>
                    <span class="text-slate-500">Aturan final, private, &amp; Signature</span>
                </a>
                <a href="tugas1_variadic.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">tugas1_variadic.php</strong>
                    <span class="text-slate-500">Tugas 1: Refleksi Variadic vs Overload</span>
                </a>
                <a href="tugas2_presenter.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">tugas2_presenter.php</strong>
                    <span class="text-slate-500">Tugas 2: showData(id, name, major)</span>
                </a>
                <a href="tugas3_international.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">tugas3_international.php</strong>
                    <span class="text-slate-500">Tugas 3: Integrasi InternationalStudent</span>
                </a>
                <a href="tugas4_analisis.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">tugas4_analisis.php</strong>
                    <span class="text-slate-500">Tugas 4: Dampak final, private, LSP</span>
                </a>
                <a href="tugas5_refleksi.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">tugas5_refleksi.php</strong>
                    <span class="text-slate-500">Tugas 5: Refleksi Keputusan Desain</span>
                </a>
                <a href="latihan_kalkulator.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">latihan_kalkulator.php</strong>
                    <span class="text-slate-500">Latihan DOCX: Kalkulator 4 Argumen</span>
                </a>
                <a href="latihan_hewan.php" class="p-3 rounded-lg border border-slate-200 hover:border-blue-400 bg-slate-50 transition-colors block">
                    <strong class="text-blue-900 block">latihan_hewan.php</strong>
                    <span class="text-slate-500">Latihan DOCX: Hierarki Hewan &amp; Ayam</span>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-100 border-t border-slate-200 py-6 text-center text-xs text-slate-500 mt-12">
        <p>&copy; 2026 Program Studi Teknik Informatika &bull; Universitas Muhammadiyah Sukabumi</p>
        <p class="mt-1">Repositori Praktikum PBO PHP: <a href="https://github.com/XanderID/pbo-praktikum-php" target="_blank" class="text-blue-800 underline">https://github.com/XanderID/pbo-praktikum-php</a></p>
    </footer>

    <script>
        function toggleTypeFields() {
            const type = document.getElementById('type').value;
            const beasiswa = document.getElementById('field_beasiswa');
            const internasional = document.getElementById('field_internasional');

            if (type === 'beasiswa') {
                beasiswa.classList.remove('hidden');
                internasional.classList.add('hidden');
            } else if (type === 'internasional') {
                beasiswa.classList.add('hidden');
                internasional.classList.remove('hidden');
            } else {
                beasiswa.classList.add('hidden');
                internasional.classList.add('hidden');
            }
        }

        function togglePresenterInputs() {
            const count = parseInt(document.getElementById('param_count').value);
            const arg1 = document.getElementById('p_arg1');
            const arg2 = document.getElementById('p_arg2');
            const arg3 = document.getElementById('p_arg3');

            if (count === 0) {
                arg1.classList.add('hidden');
                arg2.classList.add('hidden');
                arg3.classList.add('hidden');
            } else if (count === 1) {
                arg1.classList.remove('hidden');
                arg2.classList.add('hidden');
                arg3.classList.add('hidden');
            } else if (count === 2) {
                arg1.classList.remove('hidden');
                arg2.classList.remove('hidden');
                arg3.classList.add('hidden');
            } else {
                arg1.classList.remove('hidden');
                arg2.classList.remove('hidden');
                arg3.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
