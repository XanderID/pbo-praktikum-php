<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/RegularStudent.php';
require_once __DIR__ . '/ScholarshipStudent.php';
require_once __DIR__ . '/InternationalStudent.php';

/**
 * Class StudentRepository (Repositori CRUD Mahasiswa Polimorfis)
 * 
 * Menyimpan dan mengelola seluruh varian objek Student (RegularStudent, ScholarshipStudent,
 * InternationalStudent) ke dalam penyimpanan sesi PHP tanpa perlu mengetahui implementasi
 * child class secara spesifik (prinsip substitusi Liskov dan keterbukaan polimorfisme).
 */
class StudentRepository
{
    private const SESSION_KEY = 'pbo08_students';

    /**
     * @var array<string, Student>
     */
    private array $storage = [];

    public function __construct(?array $initialData = null)
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }

        if ($initialData !== null) {
            $this->storage = [];
            foreach ($initialData as $item) {
                if ($item instanceof Student) {
                    $this->storage[$item->getId()] = $item;
                }
            }
            return;
        }

        if (isset($_SESSION[self::SESSION_KEY]) && is_array($_SESSION[self::SESSION_KEY])) {
            $this->storage = [];
            foreach ($_SESSION[self::SESSION_KEY] as $serialized) {
                $obj = @unserialize($serialized);
                if ($obj instanceof Student) {
                    $this->storage[$obj->getId()] = $obj;
                }
            }
        } else {
            $this->initSampleData();
        }
    }

    /**
     * Mengisi data awal demonstrasi praktikum.
     */
    public function initSampleData(): void
    {
        $this->storage = [
            'M01' => new RegularStudent('M01', 'Alya', 5000000.0),
            'M02' => new ScholarshipStudent('M02', 'Bima', 5000000.0, 40.0),
            'M03' => new InternationalStudent('M03', 'Carlos Gomez', 5000000.0, 'Spanyol', 1500000.0, 1.0)
        ];
        $this->syncSession();
    }

    public function reset(): void
    {
        $this->initSampleData();
    }

    /**
     * Menyimpan data mahasiswa baru.
     */
    public function save(Student $student): bool
    {
        $id = $student->getId();
        if (isset($this->storage[$id])) {
            throw new InvalidArgumentException("ID Mahasiswa '{$id}' sudah terdaftar pada repositori.");
        }
        $this->storage[$id] = $student;
        $this->syncSession();
        return true;
    }

    /**
     * Memperbarui data mahasiswa yang sudah ada.
     */
    public function update(Student $student): bool
    {
        $id = $student->getId();
        if (!isset($this->storage[$id])) {
            throw new InvalidArgumentException("Mahasiswa dengan ID '{$id}' tidak ditemukan untuk diperbarui.");
        }
        $this->storage[$id] = $student;
        $this->syncSession();
        return true;
    }

    /**
     * Menghapus data mahasiswa berdasarkan ID.
     */
    public function delete(string $id): bool
    {
        if (isset($this->storage[$id])) {
            unset($this->storage[$id]);
            $this->syncSession();
            return true;
        }
        return false;
    }

    /**
     * Mencari mahasiswa berdasarkan ID.
     */
    public function getById(string $id): ?Student
    {
        return $this->storage[$id] ?? null;
    }

    /**
     * Mengambil seluruh koleksi objek Student.
     * @return array<string, Student>
     */
    public function getAll(): array
    {
        return $this->storage;
    }

    /**
     * Menghitung total mahasiswa terdaftar.
     */
    public function count(): int
    {
        return count($this->storage);
    }

    /**
     * Sinkronisasi state lokal ke dalam $_SESSION.
     */
    private function syncSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $serialized = [];
            foreach ($this->storage as $id => $obj) {
                $serialized[$id] = serialize($obj);
            }
            $_SESSION[self::SESSION_KEY] = $serialized;
        }
    }
}
