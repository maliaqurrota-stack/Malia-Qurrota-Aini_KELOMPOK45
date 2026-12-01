<?php
class Produk {
    protected $nama;
    protected $harga;
    protected $stok;
    protected $diskonPersen;

    public function __construct($nama, $harga, $stok, $diskonPersen = 0) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->diskonPersen = $diskonPersen;
    }

    public function hitungHargaAkhir() {
        return $this->harga - ($this->harga * ($this->diskonPersen / 100));
    }

    public function tampilkanInfo() {
        echo "Nama Produk   : " . $this->nama . "<br>";
        echo "Harga Asli    : Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok          : " . $this->stok . "<br>";
        echo "Diskon        : " . $this->diskonPersen . "%<br>";
        echo "Harga Akhir   : Rp " . number_format($this->hitungHargaAkhir(), 0, ',', '.') . "<br>";
    }

    public function kurangistok($jumlah) {
        if ($this->stok >= $jumlah) {
            $this->stok -= $jumlah;
            return true;
        }
        return false;
    }
}

echo "<h3>Pengujian Objek 1:</h3>";
$produk1 = new Produk("Buku Pemrograman PHP", 100000, 10, 10);
$produk1->tampilkanInfo();

if ($produk1->kurangistok(3)) {
    echo "Stok berhasil dikurangi 3. Sisa stok sekarang: " . $produk1->hitungHargaAkhir() ? "" : "" ;
}
echo "<br>";

echo "<h3>Pengujian Objek 2:</h3>";
$produk2 = new Produk("Mouse Wireless", 150000, 5, 0); 
$produk2->tampilkanInfo();
$beli = 10;
if ($produk2->kurangistok($beli)) {
    echo "Pembelian $beli berhasil.<br>";
} else {
    echo "Pembelian $beli gagal, stok tidak cukup!<br>";
}
?>