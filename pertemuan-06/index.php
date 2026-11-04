<?php
declare(strict_types=1);

// Berkas Utama Dashboard CRUD Mahasiswa berbasis Inheritance (Pewarisan Class)
// Modul Praktikum PBO Pertemuan 6: Inheritance
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

// Kelas-kelas model dan repositori wajib dimuat sebelum session_start untuk serialisasi objek turunan
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/MahasiswaReguler.php';
require_once __DIR__ . '/MahasiswaBeasiswa.php';
require_once __DIR__ . '/DataMahasiswa.php';
require_once __DIR__ . '/../libs/bootstrap.php';

session_start();

function aman(mixed $nilai): string
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Inisialisasi repositori dengan data sesi
$repo = new DataMahasiswa($_SESSION['pbo6_mahasiswa'] ?? []);

// Ambil pesan notifikasi flash
$pesanSukses = $_SESSION['pbo6_flash_sukses'] ?? '';
$pesanGalat  = $_SESSION['pbo6_flash_galat'] ?? '';
unset($_SESSION['pbo6_flash_sukses'], $_SESSION['pbo6_flash_galat']);

$daftarProdi = [
    'Teknik Informatika' => 'Teknik Informatika (Fakultas Sains dan Teknologi)',
    'Sistem Informasi'   => 'Sistem Informasi (Fakultas Sains dan Teknologi)',
    'Teknik Sipil'       => 'Teknik Sipil (Fakultas Sains dan Teknologi)',
    'Pendidikan TI'      => 'Pendidikan Teknologi Informasi (FKIP)'
];

// Inisialisasi CSRF Token
if (empty($_SESSION['pbo6_csrf'])) {
    $_SESSION['pbo6_csrf'] = bin2hex(random_bytes(32));
}

// Penanganan Request Formulir POST (Tambah, Ubah, Hapus, Reset)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tokenPost = (string)($_POST['csrf_token'] ?? '');
        if (!hash_equals($_SESSION['pbo6_csrf'], $tokenPost)) {
            throw new InvalidArgumentException("Token verifikasi keamanan formulir tidak valid.");
        }

        $aksi = (string)($_POST['aksi'] ?? '');

        if ($aksi === 'hapus') {
            $nimHapus = trim((string)($_POST['nim'] ?? ''));
            if (!$repo->hapus($nimHapus)) {
                throw new InvalidArgumentException("Data mahasiswa dengan NIM {$nimHapus} tidak ditemukan.");
            }
            $_SESSION['pbo6_mahasiswa'] = $repo->semua();
            $_SESSION['pbo6_flash_sukses'] = "Data mahasiswa dengan NIM {$nimHapus} berhasil dihapus.";
            header('Location: index.php');
            exit;
        } elseif ($aksi === 'reset') {
            $repo->reset();
            $_SESSION['pbo6_mahasiswa'] = $repo->semua();
            $_SESSION['pbo6_flash_sukses'] = "Repositori berhasil di-reset ke data simulasi awal inheritance.";
            header('Location: index.php');
            exit;
        } elseif (in_array($aksi, ['tambah', 'ubah'], true)) {
            $nimLama  = trim((string)($_POST['nim_lama'] ?? ''));
            $nimInput = trim((string)($_POST['nim'] ?? ''));
            $nama     = trim((string)($_POST['nama'] ?? ''));
            $prodi    = trim((string)($_POST['prodi'] ?? 'Teknik Informatika'));
            $jenis    = trim((string)($_POST['jenis'] ?? 'reguler'));

            $semesterRaw = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
            $uktRaw      = filter_var($_POST['ukt'] ?? null, FILTER_VALIDATE_INT);

            if ($semesterRaw === false || $semesterRaw < 1 || $semesterRaw > 14) {
                throw new InvalidArgumentException("Semester harus berupa bilangan bulat antara 1 sampai 14.");
            }

            if ($uktRaw === false || $uktRaw < 0) {
                throw new InvalidArgumentException("UKT harus berupa bilangan bulat non-negatif.");
            }

            $nimFinal = ($aksi === 'ubah') ? $nimLama : $nimInput;

            // Instansiasi polimorfis berdasarkan jenis mahasiswa yang dipilih
            if ($jenis === 'reguler') {
                $mhsBaru = new MahasiswaReguler(
                    nim: $nimFinal,
                    nama: $nama,
                    prodi: $prodi,
                    semester: (int)$semesterRaw,
                    ukt: (int)$uktRaw
                );
            } elseif ($jenis === 'beasiswa') {
                $potonganRaw = filter_var($_POST['potongan'] ?? null, FILTER_VALIDATE_INT);
                if ($potonganRaw === false || $potonganRaw < 0 || $potonganRaw > 100) {
                    throw new InvalidArgumentException("Potongan beasiswa harus berupa persentase antara 0 sampai 100 persen.");
                }
                $mhsBaru = new MahasiswaBeasiswa(
                    nim: $nimFinal,
                    nama: $nama,
                    prodi: $prodi,
                    semester: (int)$semesterRaw,
                    ukt: (int)$uktRaw,
                    potonganPersen: (int)$potonganRaw
                );
            } else {
                throw new InvalidArgumentException("Jenis kategori mahasiswa tidak dikenali sistem.");
            }

            if ($aksi === 'tambah') {
                if (!$repo->tambah($mhsBaru)) {
                    throw new InvalidArgumentException("NIM {$nimFinal} sudah terdaftar. Gunakan NIM yang unik.");
                }
                $_SESSION['pbo6_flash_sukses'] = "Mahasiswa " . $mhsBaru->getNama() . " (" . $mhsBaru->getJenis() . ") berhasil ditambahkan.";
            } else {
                if (!$repo->ubah($nimLama, $mhsBaru)) {
                    throw new InvalidArgumentException("Gagal memperbarui data. NIM lama tidak cocok atau tidak ditemukan.");
                }
                $_SESSION['pbo6_flash_sukses'] = "Perubahan data mahasiswa " . $mhsBaru->getNama() . " (" . $mhsBaru->getJenis() . ") berhasil disimpan.";
            }

            $_SESSION['pbo6_mahasiswa'] = $repo->semua();
            header('Location: index.php');
            exit;
        }
    } catch (InvalidArgumentException $e) {
        $pesanGalat = $e->getMessage();
    } catch (\Throwable $e) {
        $pesanGalat = "Terjadi kesalahan sistem: " . $e->getMessage();
    }
}

// Mode Edit (Jika terdapat parameter nim pada query GET)
$nimEdit = trim((string)($_GET['edit'] ?? ''));
$dataEdit = ($nimEdit !== '') ? $repo->cari($nimEdit) : null;
$modeEdit = ($dataEdit !== null);

$koleksiMahasiswa = $repo->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa Inheritance - Modul Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script>
        function toggleBeasiswaField() {
            const jenisSelect = document.getElementById('inputJenis');
            const potonganContainer = document.getElementById('containerPotongan');
            const inputPotongan = document.getElementById('inputPotongan');
            if (jenisSelect.value === 'beasiswa') {
                potonganContainer.classList.remove('hidden');
                inputPotongan.required = true;
            } else {
                potonganContainer.classList.add('hidden');
                inputPotongan.required = false;
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-6xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "CRUD Mahasiswa - Inheritance"); ?>

        <!-- Hero Card -->
        <header class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <span class="bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                    Tugas 3 &bull; Polimorfisme Pewarisan Kelas
                </span>
                <span class="text-xs text-blue-200">
                    Total Mahasiswa: <?php echo count($koleksiMahasiswa); ?> Orang Terdaftar
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                Sistem Manajemen Mahasiswa Berbasis Inheritance
            </h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Superclass abstrak <code>Mahasiswa</code> mewariskan identitas dasar kepada <code>MahasiswaReguler</code> dan <code>MahasiswaBeasiswa</code>. Repositori menyimpan objek secara polimorfis dan menghitung biaya akhir kuliah otomatis via <code>$m-&gt;hitungBiaya()</code>.
            </p>
        </header>

        <!-- Menu Navigasi Modul 06 -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap gap-2 text-xs font-semibold">
            <span class="text-slate-400 py-1.5 px-2">Eksperimen Modul:</span>
            <a href="contoh1.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 1 (extends)</a>
            <a href="contoh2.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 2 (parent::__construct)</a>
            <a href="contoh3.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 3 (private vs protected)</a>
            <a href="contoh4.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 4 (Overriding)</a>
            <a href="contoh5.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 5 (parent:: & Trait)</a>
            <a href="tugas1_diagram.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Tugas 1 (Diagram Class)</a>
            <a href="tugas2_pegawai.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Tugas 2 (Pegawai)</a>
            <a href="tugas4_analisis.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Tugas 4 (IS-A vs HAS-A)</a>
            <a href="demo_konsep.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Demo Konsep CLI</a>
        </div>

        <!-- Alert Notifikasi Flash -->
        <?php if (!empty($pesanSukses)): ?>
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-sm font-semibold flex items-center justify-between">
                <span><?php echo aman($pesanSukses); ?></span>
                <span class="text-xs bg-emerald-200 text-emerald-900 px-2 py-0.5 rounded">Sukses</span>
            </div>
        <?php endif; ?>

        <?php if (!empty($pesanGalat)): ?>
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-sm font-semibold flex items-center justify-between">
                <span><?php echo aman($pesanGalat); ?></span>
                <span class="text-xs bg-rose-200 text-rose-900 px-2 py-0.5 rounded">Galat Validasi</span>
            </div>
        <?php endif; ?>

        <!-- Formulir Input & Edit Data Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        <?php echo $modeEdit ? 'Formulir Edit Mahasiswa (Mendukung Alih Kategori)' : 'Formulir Pendaftaran Mahasiswa Baru'; ?>
                    </h2>
                    <p class="text-xs text-slate-500">
                        <?php echo $modeEdit ? 'NIM terkunci permanen; kategori Reguler/Beasiswa dapat diubah secara polimorfis' : 'Pilih jenis mahasiswa untuk memuat parameter biaya yang sesuai'; ?>
                    </p>
                </div>
                <?php if ($modeEdit): ?>
                    <a href="index.php" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-1.5 px-3 rounded-lg transition border border-slate-200">
                        Batalkan Edit
                    </a>
                <?php endif; ?>
            </div>

            <form action="index.php" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo6_csrf']); ?>">
                <input type="hidden" name="aksi" value="<?php echo $modeEdit ? 'ubah' : 'tambah'; ?>">
                <?php if ($modeEdit): ?>
                    <input type="hidden" name="nim_lama" value="<?php echo aman($dataEdit->getNim()); ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- NIM -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">
                            NIM *
                            <?php if ($modeEdit): ?>
                                <span class="text-blue-700 font-normal">(Read-Only)</span>
                            <?php endif; ?>
                        </label>
                        <input type="text" name="nim" 
                               value="<?php echo aman($modeEdit ? $dataEdit->getNim() : ($_POST['nim'] ?? '')); ?>"
                               <?php echo $modeEdit ? 'readonly class="w-full bg-slate-100 text-slate-500 border border-slate-200 rounded-xl px-3.5 py-2 text-sm font-mono cursor-not-allowed"' : 'required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm font-mono focus:border-blue-800 focus:outline-none" placeholder="Contoh: 2530521082"'; ?>>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="space-y-1 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Nama Lengkap Mahasiswa *</label>
                        <input type="text" name="nama" required
                               value="<?php echo aman($modeEdit ? $dataEdit->getNama() : ($_POST['nama'] ?? '')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none"
                               placeholder="Nama lengkap mahasiswa">
                    </div>

                    <!-- Program Studi -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Program Studi *</label>
                        <select name="prodi" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none">
                            <?php 
                            $prodiAktif = $modeEdit ? $dataEdit->getProdi() : ($_POST['prodi'] ?? 'Teknik Informatika');
                            foreach ($daftarProdi as $kd => $lbl): ?>
                                <option value="<?php echo aman($kd); ?>" <?php echo $prodiAktif === $kd ? 'selected' : ''; ?>>
                                    <?php echo aman($lbl); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Semester -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Semester (1 - 14) *</label>
                        <input type="number" name="semester" min="1" max="14" required
                               value="<?php echo aman($modeEdit ? (string)$dataEdit->getSemester() : ($_POST['semester'] ?? '1')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none">
                    </div>

                    <!-- Kategori Mahasiswa (Inheritance Polymorphism) -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Kategori Mahasiswa (Jenis Class) *</label>
                        <?php
                        $jenisAktif = 'reguler';
                        if ($modeEdit) {
                            $jenisAktif = ($dataEdit instanceof MahasiswaBeasiswa) ? 'beasiswa' : 'reguler';
                        } elseif (isset($_POST['jenis'])) {
                            $jenisAktif = (string)$_POST['jenis'];
                        }
                        ?>
                        <select id="inputJenis" name="jenis" onchange="toggleBeasiswaField()" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm font-semibold text-blue-900 focus:border-blue-800 focus:outline-none">
                            <option value="reguler" <?php echo $jenisAktif === 'reguler' ? 'selected' : ''; ?>>
                                Mahasiswa Reguler (Class MahasiswaReguler)
                            </option>
                            <option value="beasiswa" <?php echo $jenisAktif === 'beasiswa' ? 'selected' : ''; ?>>
                                Mahasiswa Beasiswa (Class MahasiswaBeasiswa)
                            </option>
                        </select>
                    </div>

                    <!-- Nominal UKT -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Nominal UKT Pokok (Rp) *</label>
                        <?php
                        $uktVal = '5000000';
                        if ($modeEdit) {
                            $uktVal = (string)$dataEdit->getUkt();
                        } elseif (isset($_POST['ukt'])) {
                            $uktVal = (string)$_POST['ukt'];
                        }
                        ?>
                        <input type="number" name="ukt" min="0" required
                               value="<?php echo aman($uktVal); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm font-mono focus:border-blue-800 focus:outline-none"
                               placeholder="Contoh: 5000000">
                    </div>

                    <!-- Potongan Beasiswa (Dinamis Aktif jika Beasiswa) -->
                    <div id="containerPotongan" class="space-y-1 <?php echo $jenisAktif === 'beasiswa' ? '' : 'hidden'; ?>">
                        <label class="text-xs font-bold text-emerald-800 block">Potongan Beasiswa (%) *</label>
                        <?php
                        $potonganVal = '50';
                        if ($modeEdit && $dataEdit instanceof MahasiswaBeasiswa) {
                            $potonganVal = (string)$dataEdit->getPotonganPersen();
                        } elseif (isset($_POST['potongan'])) {
                            $potonganVal = (string)$_POST['potongan'];
                        }
                        ?>
                        <input id="inputPotongan" type="number" name="potongan" min="0" max="100"
                               value="<?php echo aman($potonganVal); ?>"
                               class="w-full bg-emerald-50/50 border border-emerald-300 text-emerald-900 rounded-xl px-3.5 py-2 text-sm font-mono focus:border-emerald-700 focus:outline-none"
                               placeholder="0 - 100">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-[11px] text-slate-500">
                        * Data divalidasi oleh konstruktor parent <code>Mahasiswa</code> dan child class terkait.
                    </p>
                    <button type="submit" class="bg-blue-800 hover:bg-blue-900 text-white font-bold text-xs md:text-sm py-2.5 px-6 rounded-xl transition shadow-sm">
                        <?php echo $modeEdit ? 'Simpan Perubahan' : 'Daftarkan Mahasiswa'; ?>
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Koleksi Data Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Daftar Mahasiswa & Kalkulasi Biaya Polimorfis</h2>
                    <p class="text-xs text-slate-500">Biaya akhir dihitung otomatis oleh method overriding masing-masing child class</p>
                </div>
                <form action="index.php" method="POST" onsubmit="return confirm('Reset data ke kondisi awal modul 06?');">
                    <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo6_csrf']); ?>">
                    <input type="hidden" name="aksi" value="reset">
                    <button type="submit" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-1.5 px-3 rounded-lg border border-slate-200 transition">
                        Reset Data Awal
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200">No.</th>
                            <th class="p-3 border-b border-slate-200">NIM</th>
                            <th class="p-3 border-b border-slate-200">Nama Mahasiswa</th>
                            <th class="p-3 border-b border-slate-200">Program Studi</th>
                            <th class="p-3 border-b border-slate-200 text-center">Semester</th>
                            <th class="p-3 border-b border-slate-200 text-center">Kategori</th>
                            <th class="p-3 border-b border-slate-200 text-right">UKT Dasar</th>
                            <th class="p-3 border-b border-slate-200 text-center">Potongan</th>
                            <th class="p-3 border-b border-slate-200 text-right">Biaya Akhir</th>
                            <th class="p-3 border-b border-slate-200 text-center">Aksi Operasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($koleksiMahasiswa)): ?>
                            <tr>
                                <td colspan="10" class="p-6 text-center text-slate-400 font-medium">
                                    Belum ada data mahasiswa tersimpan di repositori sesi.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $nomorUrut = 1;
                            foreach ($koleksiMahasiswa as $mhs): 
                                $isBeasiswa = ($mhs instanceof MahasiswaBeasiswa);
                            ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-3 text-slate-500 font-mono"><?php echo $nomorUrut++; ?></td>
                                    <td class="p-3 font-mono font-bold text-blue-900"><?php echo aman($mhs->getNim()); ?></td>
                                    <td class="p-3 font-bold text-slate-800"><?php echo aman($mhs->getNama()); ?></td>
                                    <td class="p-3 text-slate-700"><?php echo aman($mhs->getProdi()); ?></td>
                                    <td class="p-3 text-center">
                                        <span class="inline-block bg-slate-100 text-slate-700 font-bold px-2 py-0.5 rounded text-[11px] border border-slate-200">
                                            Smt <?php echo aman((string)$mhs->getSemester()); ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold <?php echo $isBeasiswa ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-900 border border-blue-200'; ?>">
                                            <?php echo aman($mhs->getJenis()); ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-right font-mono text-slate-700">
                                        Rp<?php echo number_format($mhs->getUkt(), 0, ',', '.'); ?>
                                    </td>
                                    <td class="p-3 text-center font-mono">
                                        <?php if ($isBeasiswa): ?>
                                            <span class="text-emerald-700 font-bold"><?php echo $mhs->getPotonganPersen(); ?>%</span>
                                        <?php else: ?>
                                            <span class="text-slate-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3 text-right font-mono font-bold <?php echo $isBeasiswa ? 'text-emerald-700' : 'text-blue-900'; ?>">
                                        Rp<?php echo number_format($mhs->hitungBiaya(), 0, ',', '.'); ?>
                                    </td>
                                    <td class="p-3 text-center">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="index.php?edit=<?php echo urlencode($mhs->getNim()); ?>" 
                                               class="bg-blue-50 hover:bg-blue-100 text-blue-900 font-bold px-2.5 py-1 rounded-lg border border-blue-200 transition">
                                                Edit
                                            </a>
                                            <form action="index.php" method="POST" class="inline" onsubmit="return confirm('Hapus data mahasiswa <?php echo aman($mhs->getNama()); ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo6_csrf']); ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <input type="hidden" name="nim" value="<?php echo aman($mhs->getNim()); ?>">
                                                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-800 font-bold px-2.5 py-1 rounded-lg border border-rose-200 transition">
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
        </section>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
