<?php
class KonversiSuhu {
    public $celsius;

    // Constructor untuk inisialisasi nilai celsius
    function __construct($celsius) {
        $this->celsius = $celsius;
    }

    // Method untuk menampilkan hasil konversi
    function tampilkanKonversi() {
        // Array konversi suhu
        $hasil = array(
            "celsius"    => $this->celsius,
            "reamur"     => $this->celsius * 4/5,
            "fahrenheit" => ($this->celsius * 9/5) + 32,
            "kelvin"     => $this->celsius + 273.15
        );

        echo "<h2>Konversi Suhu dari Celcius</h2>";

        // Perulangan array dengan percabangan
        foreach ($hasil as $satuan => $nilai) {
            if ($satuan == "celsius") {
                echo "Suhu dalam $satuan = <b>$nilai derajat</b><br><br>";
            } else {
                echo "Suhu dalam $satuan = <b>$nilai derajat</b><br>";
            }
        }

        echo "<br><i>Sekian konversi suhu yang bisa dilakukan</i>";
    }
}

// Input GET
$celsius = isset($_GET['c']) ? $_GET['c'] : 36;

// Buat objek dan panggil method
$konversi = new KonversiSuhu($celsius);
$konversi->tampilkanKonversi();
?>
