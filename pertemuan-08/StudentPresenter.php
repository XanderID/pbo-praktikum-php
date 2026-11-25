<?php
declare(strict_types=1);

/**
 * Class StudentPresenter (Komponen Presentasi Berbasis Magic Method __call)
 * 
 * Mendemonstrasikan mekanisme Overloading pada PHP melalui magic method __call().
 * Menangani variasi pemanggilan method showData() secara dinamis berdasarkan jumlah
 * dan tipe argumen (1, 2, atau 3 parameter string), serta melempar exception terstruktur
 * untuk pemanggilan ilegal atau method yang tidak terdefinisi.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */
class StudentPresenter
{
    /**
     * Magic Method __call()
     * Dipanggil otomatis ketika method instance yang diakses tidak dideklarasikan secara eksplisit.
     * 
     * @param string $name Nama method yang dipanggil
     * @param array $args Daftar argumen yang dilewatkan
     * @return mixed Hasil formatting string presentasi
     * @throws InvalidArgumentException Jika jumlah atau tipe argumen showData() tidak valid
     * @throws BadMethodCallException Jika nama method bukan 'showData'
     */
    public function __call(string $name, array $args): mixed
    {
        if ($name === 'showData') {
            $count = count($args);

            // Validasi jumlah argumen: Wajib 1, 2, atau 3 argumen
            if ($count < 1 || $count > 3) {
                throw new InvalidArgumentException('Expected 1, 2, or 3 strings: jumlah argumen harus 1, 2, atau 3 parameter.');
            }

            // Validasi tipe data: Seluruh argumen wajib bertipe string
            foreach ($args as $idx => $arg) {
                if (!is_string($arg)) {
                    throw new InvalidArgumentException(sprintf(
                        'Argumen ke-%d wajib bertipe string, nilai %s diberikan.',
                        $idx + 1,
                        gettype($arg)
                    ));
                }
            }

            // Penanganan variasi pola pemanggilan showData
            return match ($count) {
                1 => 'Name: ' . $args[0],
                2 => 'ID: ' . $args[0] . ', Name: ' . $args[1],
                3 => 'ID: ' . $args[0] . ', Name: ' . $args[1] . ', Major: ' . $args[2]
            };
        }

        // Jika nama method tidak dikenali oleh presenter
        throw new BadMethodCallException(sprintf(
            "Method '%s' tidak ditemukan pada presenter %s.",
            $name,
            static::class
        ));
    }
}
