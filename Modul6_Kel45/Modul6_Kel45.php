<?php

class PemainBasket {

    private $nama;
    private $tim;
    private $posisi;

    public function __construct($nama, $tim, $posisi) {
        $this->nama = $nama;
        $this->tim = $tim;
        $this->posisi = $posisi;
    }

    public function setTim($timBaru) {
        $this->tim = $timBaru;
    }

    public function setPosisi($posisiBaru) {
        $this->posisi = $posisiBaru;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getTim() {
        return $this->tim;
    }

    public function getPosisi() {
        return $this->posisi;
    }
}

// Membuat objek pemain basket
$pemain = new PemainBasket(
    "LeBron James",
    "Los Angeles Lakers",
    "Small Forward"
);

echo "-- Tahun 2025 --<br>";
echo "Nama: " . $pemain->getNama() . "<br>";
echo "Tim: " . $pemain->getTim() . "<br>";
echo "Posisi: " . $pemain->getPosisi() . "<br>";

// Mengubah data pemain
$pemain->setTim("Cleveland Cavaliers");
$pemain->setPosisi("Power Forward");

echo "<br>-- Tahun 2026 --<br>";
echo "Nama: " . $pemain->getNama() . "<br>";
echo "Tim: " . $pemain->getTim() . "<br>";
echo "Posisi: " . $pemain->getPosisi() . "<br>";

?>
