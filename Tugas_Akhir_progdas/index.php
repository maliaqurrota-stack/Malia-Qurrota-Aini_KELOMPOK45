<?php
require 'fungsi.php';
require 'Donor.php';

$data  = muatData();
$pesan = $_GET['pesan'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];

    switch ($aksi) {
        case 'daftar':
            $donor  = new Donor(
                trim($_POST['nama']),
                (int) $_POST['usia'],
                (float) $_POST['berat'],
                (float) $_POST['hb'],
                $_POST['golongan']
            );
            $alasan = cekKelayakan($donor->usia, $donor->berat, $donor->hb);

            if ($donor->nama === '' || !in_array($donor->golongan, $daftar_golongan)) {
                $pesan = 'Nama dan golongan darah wajib diisi.';
            } elseif (count($alasan) > 0) {
                $pesan = $donor->nama . ' belum bisa donor: ' . implode(' ', $alasan);
            } else {
                $data['antrean'][] = get_object_vars($donor);
                $pesan = $donor->ringkasan() . ' masuk antrean.';
            }
            break;

        case 'proses':
            $donor = array_shift($data['antrean']);
            if ($donor) {
                $data['stok'][$donor['golongan']]++;
                $data['riwayat'][] = $donor;
                $pesan = $donor['nama'] . ' selesai donor, stok ' . $donor['golongan'] . ' +1.';
            } else {
                $pesan = 'Antrean kosong.';
            }
            break;

        case 'batal':
            $terakhir = array_pop($data['riwayat']);
            if ($terakhir) {
                $data['stok'][$terakhir['golongan']]--;
                $pesan = 'Donor ' . $terakhir['nama'] . ' dibatalkan, stok ' . $terakhir['golongan'] . ' -1.';
            } else {
                $pesan = 'Belum ada riwayat.';
            }
            break;
    }

    simpanData($data);
    header('Location: index.php?pesan=' . urlencode($pesan));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DonorKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>DonorKu</h1>
<p class="sub">Sistem Manajemen Jadwal Donor Darah dan Stok Kantong Darah</p>

<?php if ($pesan !== ''): ?>
    <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<section>
    <h2>Stok darah</h2>
    <div class="stok">
        <?php foreach ($data['stok'] as $gol => $jumlah): ?>
            <div class="kotak <?= strtolower(statusStok($jumlah)) ?>">
                <strong><?= $gol ?></strong>
                <span class="angka"><?= $jumlah ?></span>
                <small><?= statusStok($jumlah) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Daftar donor</h2>
    <form method="post">
        <input type="hidden" name="aksi" value="daftar">
        <label>Nama <input type="text" name="nama" required></label>
        <label>Usia <input type="number" name="usia" required></label>
        <label>Berat (kg) <input type="number" name="berat" step="0.1" required></label>
        <label>Hemoglobin (g/dL) <input type="number" name="hb" step="0.1" required></label>
        <label>Golongan darah
            <select name="golongan" required>
                <option value="">Pilih</option>
                <?php foreach ($daftar_golongan as $g): ?>
                    <option value="<?= $g ?>"><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Daftar</button>
    </form>
    <p class="sub">Syarat: usia 17-60 tahun, berat minimal 45 kg, Hb 12,5-17 g/dL.</p>
</section>

<section>
    <h2>Antrean donor (<?= count($data['antrean']) ?>)</h2>
    <?php if (count($data['antrean']) === 0): ?>
        <p>Belum ada yang mengantre.</p>
    <?php else: ?>
        <table>
            <tr><th>No</th><th>Nama</th><th>Golongan</th><th>Usia</th></tr>
            <?php foreach ($data['antrean'] as $i => $d): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= $d['golongan'] ?></td>
                    <td><?= $d['usia'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <form method="post">
            <input type="hidden" name="aksi" value="proses">
            <button type="submit">Proses donor nomor 1</button>
        </form>
    <?php endif; ?>
</section>

<section>
    <h2>Riwayat donor (<?= count($data['riwayat']) ?>)</h2>
    <?php if (count($data['riwayat']) === 0): ?>
        <p>Belum ada riwayat.</p>
    <?php else: ?>
        <ul>
            <?php foreach (array_reverse($data['riwayat']) as $r): ?>
                <li><?= htmlspecialchars($r['nama']) ?> (<?= $r['golongan'] ?>)</li>
            <?php endforeach; ?>
        </ul>
        <form method="post">
            <input type="hidden" name="aksi" value="batal">
            <button type="submit" class="sekunder">Batalkan donor terakhir</button>
        </form>
    <?php endif; ?>
</section>
</body>
</html>