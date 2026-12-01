<?php
// Modul 1: variabel dan array
$daftar_golongan = ['A', 'B', 'AB', 'O'];
$file_data = __DIR__ . '/data.json';

// Modul 4: function
// Modul 2: pengkondisian (if). Hasil kosong berarti layak donor.
function cekKelayakan($usia, $berat, $hb)
{
    $alasan = [];

    if ($usia < 17 || $usia > 60) {
        $alasan[] = 'Usia harus 17-60 tahun.';
    }
    if ($berat < 45) {
        $alasan[] = 'Berat badan minimal 45 kg.';
    }
    if ($hb < 12.5 || $hb > 17) {
        $alasan[] = 'Hemoglobin harus 12,5-17 g/dL.';
    }
    return $alasan;
}

// Modul 2: if - else if - else
function statusStok($jumlah)
{
    if ($jumlah <= 5) {
        return 'Kritis';
    } elseif ($jumlah < 15) {
        return 'Menipis';
    } else {
        return 'Aman';
    }
}

function muatData()
{
    global $file_data;
    if (file_exists($file_data)) {
        return json_decode(file_get_contents($file_data), true);
    }
    return [
        'stok'    => ['A' => 10, 'B' => 10, 'AB' => 5, 'O' => 12],
        'antrean' => [],
        'riwayat' => [],
    ];
}

function simpanData($data)
{
    global $file_data;
    file_put_contents($file_data, json_encode($data, JSON_PRETTY_PRINT));
}