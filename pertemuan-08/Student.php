<?php
declare(strict_types=1);

/**
 * Abstract Class Student (Superclass Entitas Mahasiswa)
 * 
 * Mendefinisikan kontrak dasar entitas mahasiswa dengan atribut terlindungi (protected),
 * method konkret summary() yang dapat di-extend oleh subclass,
 * serta method abstrak calculateFee() yang wajib di-override oleh seluruh class turunan.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */
abstract class Student
{
    public function __construct(
        protected string $id,
        protected string $name,
        protected float $baseFee
    ) {
        $this->id = trim($id);
        $this->name = trim($name);
        if ($this->id === '') {
            throw new InvalidArgumentException('ID Mahasiswa tidak boleh kosong.');
        }
        if ($this->name === '') {
            throw new InvalidArgumentException('Nama Mahasiswa tidak boleh kosong.');
        }
        if ($baseFee < 0) {
            throw new InvalidArgumentException('Biaya dasar (base fee) tidak boleh bernilai negatif.');
        }
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBaseFee(): float
    {
        return $this->baseFee;
    }

    /**
     * Method Abstrak untuk Menghitung Biaya Perkuliahan
     * Setiap subclass wajib menyediakan implementasi spesifik (overriding).
     */
    abstract public function calculateFee(): float;

    /**
     * Ringkasan Identitas Mahasiswa
     * Dapat dipanggil kembali oleh child class menggunakan parent::summary().
     */
    public function summary(): string
    {
        return $this->id . ' - ' . $this->name;
    }

    /**
     * Mengembalikan nama kategori/jenis mahasiswa untuk kebutuhan antarmuka.
     */
    abstract public function getCategory(): string;

    /**
     * Serialisasi data ke array asosiatif.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'baseFee' => $this->baseFee,
            'calculatedFee' => $this->calculateFee(),
            'category' => $this->getCategory(),
            'summary' => $this->summary()
        ];
    }
}
