
<?php
declare(strict_types=1);

// ======================================================
// LAB 4 - STATIC, CONST, DAN FITUR PHP 8
// Nama         : Aliya Monicha
// Mata Kuliah  : Pemrograman Berorientasi Objek
// ======================================================


// ======================================================
// 1. CLASS MAHASISWA
// ======================================================

class Mahasiswa
{
    // Konstanta batas SKS
    const BATAS_SKS = 24;

    // Counter jumlah objek
    private static int $jumlah = 0;

    // Constructor Promotion
    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    // Mengambil jumlah objek mahasiswa
    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}


// ======================================================
// 2. ENUM SEMESTER
// ======================================================

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}


// ======================================================
// 3. ENUM PREDIKAT
// ======================================================

enum Predikat
{
    case SangatMemuaskan;
    case Memuaskan;
    case Cukup;
    case Kurang;

    public function label(): string
    {
        return match ($this) {
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
            self::Cukup => 'Cukup',
            self::Kurang => 'Kurang',
        };
    }
}


// ======================================================
// 4. PENGUJIAN PROGRAM
// ======================================================

// Membuat objek mahasiswa
$mhs1 = new Mahasiswa("241001", "Aliya Monicha");
$mhs2 = new Mahasiswa("241002", "Andi");
$mhs3 = new Mahasiswa("241003", "Budi");

// Menampilkan data mahasiswa
echo "=== DATA MAHASISWA ===" . PHP_EOL;

echo "NIM  : " . $mhs1->nim . PHP_EOL;
echo "Nama : " . $mhs1->nama . PHP_EOL;

echo PHP_EOL;

// Menampilkan konstanta
echo "Batas SKS : " . Mahasiswa::BATAS_SKS . PHP_EOL;

// Menampilkan jumlah objek
echo "Jumlah Mahasiswa : " . Mahasiswa::getJumlah() . PHP_EOL;

// Menampilkan enum Semester
$semester = Semester::Ganjil;
echo "Semester : " . $semester->value . PHP_EOL;

// Menampilkan enum Predikat
$predikat = Predikat::SangatMemuaskan;
echo "Predikat : " . $predikat->label() . PHP_EOL;


// ======================================================
// 5. PENGUJIAN READONLY
// ======================================================

// NIM tidak dapat diubah karena bersifat readonly.
// Jika baris berikut dijalankan, akan menghasilkan Error.

// $mhs1->nim = "241999";

?>
