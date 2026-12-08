<?php
declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';
require_once __DIR__ . '/PegawaiTetap.php';
require_once __DIR__ . '/PegawaiKontrak.php';

/**
 * Class PegawaiRepository
 *
 * Menyimpan dan mengelola koleksi objek Pegawai (PegawaiTetap & PegawaiKontrak)
 * di dalam penyimpanan sesi PHP ($_SESSION['pbo10_pegawai']) tanpa database.
 *
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 10
 */
class PegawaiRepository
{
    private const SESSION_KEY = 'pbo10_pegawai';

    /**
     * @var array<string, Pegawai>
     */
    private array $storage = [];

    public function __construct(?array $initialData = null)
    {
        if ($initialData !== null) {
            $this->storage = [];
            foreach ($initialData as $item) {
                if ($item instanceof Pegawai) {
                    $this->storage[$item->getNip()] = $item;
                }
            }
            return;
        }

        if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }

        if (isset($_SESSION[self::SESSION_KEY]) && is_array($_SESSION[self::SESSION_KEY])) {
            $this->storage = [];
            foreach ($_SESSION[self::SESSION_KEY] as $serialized) {
                $obj = @unserialize($serialized);
                if ($obj instanceof Pegawai) {
                    $this->storage[$obj->getNip()] = $obj;
                }
            }
        } else {
            $this->initSampleData();
        }
    }

    /**
     * Mengisi data sampel bawaan sesuai Modul 10 Bagian 13 (Data Pegawai).
     */
    public function initSampleData(): void
    {
        $this->storage = [
            'P001' => new PegawaiTetap('P001', 'Andi', 5000000, 1000000),
            'P002' => new PegawaiKontrak('P002', 'Siti', 3500000, 500000),
            'P003' => new PegawaiTetap('P003', 'Budi', 5000000, 1000000),
        ];
        $this->syncSession();
    }

    public function reset(): void
    {
        $this->initSampleData();
    }

    public function save(Pegawai $pegawai): bool
    {
        $nip = $pegawai->getNip();
        if (isset($this->storage[$nip])) {
            throw new InvalidArgumentException("NIP '{$nip}' sudah terdaftar dalam repositori.");
        }
        $this->storage[$nip] = $pegawai;
        $this->syncSession();
        return true;
    }

    public function update(Pegawai $pegawai): bool
    {
        $nip = $pegawai->getNip();
        if (!isset($this->storage[$nip])) {
            throw new InvalidArgumentException("Pegawai dengan NIP '{$nip}' tidak ditemukan.");
        }
        $this->storage[$nip] = $pegawai;
        $this->syncSession();
        return true;
    }

    public function delete(string $nip): bool
    {
        if (isset($this->storage[$nip])) {
            unset($this->storage[$nip]);
            $this->syncSession();
            return true;
        }
        return false;
    }

    public function getByNip(string $nip): ?Pegawai
    {
        return $this->storage[$nip] ?? null;
    }

    /**
     * @return array<string, Pegawai>
     */
    public function getAll(): array
    {
        return $this->storage;
    }

    public function count(): int
    {
        return count($this->storage);
    }

    private function syncSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $serialized = [];
            foreach ($this->storage as $nip => $obj) {
                $serialized[$nip] = serialize($obj);
            }
            $_SESSION[self::SESSION_KEY] = $serialized;
        }
    }
}
