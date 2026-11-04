<?php
declare(strict_types=1);

// Tugas 1: Diagram Class dan Analisis Desain Inheritance
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 1 - Diagram Class & Analisis Desain | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Tugas 1 - Diagram Class & Analisis Desain"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Tugas 1 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Rancangan Arsitektur Parent-Child</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Pemetaan struktur class abstrak Mahasiswa terhadap subclass MahasiswaReguler dan MahasiswaBeasiswa, analisis penempatan atribut/method, serta argumentasi pemilihan desain arsitektur.
            </p>
        </div>

        <!-- Diagram Class Visual -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Diagram Struktur Class (UML)</h2>
            
            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200 space-y-6">
                <!-- Parent Card -->
                <div class="max-w-md mx-auto bg-white border-2 border-blue-800 rounded-xl overflow-hidden shadow-sm">
                    <div class="bg-blue-900 text-white text-center py-2 px-4">
                        <span class="text-[11px] uppercase tracking-wider block text-blue-200">&laquo;abstract&raquo;</span>
                        <span class="font-bold text-sm">Mahasiswa</span>
                    </div>
                    <div class="p-3 text-xs border-b border-slate-200 space-y-1 font-mono text-slate-700 bg-slate-50/50">
                        <div>- nim : string</div>
                        <div>- nama : string</div>
                        <div>- prodi : string</div>
                        <div>- semester : int</div>
                    </div>
                    <div class="p-3 text-xs space-y-1 font-mono text-slate-700">
                        <div>+ __construct(nim, nama, prodi, semester)</div>
                        <div>+ getNim() : string</div>
                        <div>+ getNama() : string</div>
                        <div>+ getProdi() : string</div>
                        <div>+ getSemester() : int</div>
                        <div class="text-blue-800 font-bold">+ hitungBiaya() : int &laquo;abstract&raquo;</div>
                        <div class="text-blue-800 font-bold">+ getJenis() : string &laquo;abstract&raquo;</div>
                    </div>
                </div>

                <!-- Panah Pewarisan -->
                <div class="text-center font-bold text-slate-400 text-xs">
                    | (extends)<br>
                    +------------------------------------+------------------------------------+<br>
                    |                                                                         |
                </div>

                <!-- Children Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Child 1 -->
                    <div class="bg-white border-2 border-slate-300 rounded-xl overflow-hidden shadow-sm">
                        <div class="bg-slate-800 text-white text-center py-2 px-4">
                            <span class="text-[11px] uppercase tracking-wider block text-slate-300">&laquo;final class&raquo;</span>
                            <span class="font-bold text-sm">MahasiswaReguler</span>
                        </div>
                        <div class="p-3 text-xs border-b border-slate-200 space-y-1 font-mono text-slate-700 bg-slate-50/50">
                            <div>- ukt : int</div>
                        </div>
                        <div class="p-3 text-xs space-y-1 font-mono text-slate-700">
                            <div>+ __construct(..., ukt)</div>
                            <div>+ getUkt() : int</div>
                            <div class="text-emerald-700 font-bold">+ hitungBiaya() : int [UKT Penuh]</div>
                            <div class="text-emerald-700 font-bold">+ getJenis() : string ['Reguler']</div>
                        </div>
                    </div>

                    <!-- Child 2 -->
                    <div class="bg-white border-2 border-emerald-600 rounded-xl overflow-hidden shadow-sm">
                        <div class="bg-emerald-800 text-white text-center py-2 px-4">
                            <span class="text-[11px] uppercase tracking-wider block text-emerald-200">&laquo;final class&raquo;</span>
                            <span class="font-bold text-sm">MahasiswaBeasiswa</span>
                        </div>
                        <div class="p-3 text-xs border-b border-slate-200 space-y-1 font-mono text-slate-700 bg-slate-50/50">
                            <div>- ukt : int</div>
                            <div>- potonganPersen : int (0-100)</div>
                        </div>
                        <div class="p-3 text-xs space-y-1 font-mono text-slate-700">
                            <div>+ __construct(..., ukt, potongan)</div>
                            <div>+ getUkt() : int</div>
                            <div>+ getPotonganPersen() : int</div>
                            <div class="text-emerald-700 font-bold">+ hitungBiaya() : int [UKT &times; (100-potongan)/100]</div>
                            <div class="text-emerald-700 font-bold">+ getJenis() : string ['Beasiswa']</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alasan Pemilihan Desain & Analisis Access Modifier -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h3 class="text-sm font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Tiga Alasan Utama Pemilihan Desain</h3>
                <ul class="text-xs text-slate-600 space-y-2 list-decimal pl-4 leading-relaxed">
                    <li>
                        <strong>Menghilangkan Duplikasi Kode (DRY):</strong> Properti dasar <code>nim</code>, <code>nama</code>, <code>prodi</code>, <code>semester</code> beserta validasinya dipusatkan di parent, sehingga kedua subclass tidak perlu mendefinisikan ulang variabel yang identik.
                    </li>
                    <li>
                        <strong>Kontrak Antarmuka Polimorfis via Abstract Method:</strong> Mewajibkan method <code>hitungBiaya()</code> dan <code>getJenis()</code> pada parent abstract menjamin bahwa setiap objek mahasiswa yang dibuat pasti memiliki fungsi perhitungan biaya yang sah.
                    </li>
                    <li>
                        <strong>Penyederhanaan Repositori & Antarmuka:</strong> Class <code>DataMahasiswa</code> cukup menerima tipe hint umum <code>Mahasiswa $m</code>. Repositori tidak perlu percabangan <code>if/switch</code> untuk mengenali jenis objek.
                    </li>
                </ul>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h3 class="text-sm font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Komparasi Private vs Protected Nyata</h3>
                <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
                    <p>
                        <strong>Mengapa $nim Tetap Private?</strong><br>
                        NIM merupakan identitas primer objek. Jika dijadikan <code>protected</code>, subclass dapat langsung memodifikasinya tanpa melalui validasi konsistensi repositori.
                    </p>
                    <p>
                        <strong>Kapan Protected Layak Digunakan?</strong><br>
                        Protected digunakan bila child class membutuhkan akses langsung membaca data pembantu kalkulasi (misalnya atribut koefisien atau status internal kampus) tanpa ingin membuka atribut tersebut ke peramban atau controller luar.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
