<?php
class Karyawan {
    public $nama;
    public $golongan;
    public $lembur;
    public $gajiPokok;

    // Constructor (otomatis jalan saat objek dibuat)
    public function __construct($nama, $golongan, $lembur) {
        $this->nama = $nama;
        $this->golongan = $golongan;
        $this->lembur = $lembur;
        $this->gajiPokok = $this->getGajiPokok($golongan);
        echo "Data karyawan $this->nama dibuat.\n";
    }

    // Destructor (otomatis jalan saat objek dihapus)
    public function __destruct() {
        echo "Data karyawan $this->nama dihapus.\n";
    }

    // Fungsi gaji pokok sesuai golongan
    private function getGajiPokok($golongan) {
        $gaji = [
            "IIa"=>2000000,"IIb"=>2100000,"IIc"=>2200000,"IId"=>2300000,
            "IIIa"=>2400000,"IIIb"=>2500000,"IIIc"=>2600000,"IIId"=>2700000,
            "IVa"=>2800000,"IVb"=>2900000,"IVc"=>3000000,"IVd"=>3100000
        ];
        return $gaji[$golongan] ?? 0; // kalau golongan tidak ada, 0
    }

    // Hitung total gaji (gaji pokok + lembur)
    public function hitungTotalGaji() {
        $uangLembur = $this->lembur * 15000;
        return $this->gajiPokok + $uangLembur;
    }

    // Tampilkan data
    public function tampilkan() {
        echo $this->nama . " | " . $this->golongan . " | Lembur: " . $this->lembur . " jam | ";
        echo "Total Gaji: Rp " . number_format($this->hitungTotalGaji(), 0, ',', '.') . "\n";
    }
}

// ========== PROGRAM UTAMA ==========

// tanya jumlah karyawan
echo "Masukkan jumlah karyawan: ";
$jml = (int)trim(fgets(STDIN));

$daftar = [];

// input data karyawan
for ($i = 1; $i <= $jml; $i++) {
    echo "\nData karyawan ke-$i\n";
    echo "Nama: ";
    $nama = trim(fgets(STDIN));
    echo "Golongan (contoh: IIb, IIIc, IVa): ";
    $gol = trim(fgets(STDIN));
    echo "Jumlah lembur (jam): ";
    $lembur = (int)trim(fgets(STDIN));

    $daftar[] = new Karyawan($nama, $gol, $lembur);
}

// tampilkan daftar karyawan
echo "\n========== DAFTAR GAJI KARYAWAN ==========\n";
foreach ($daftar as $k) {
    $k->tampilkan();
}

// hapus objek biar destructor jalan
foreach ($daftar as $k) {
    unset($k);
}
?>
