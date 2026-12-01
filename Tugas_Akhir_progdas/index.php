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
    <h2>Diagram stok darah</h2>
    <?php
    $maks        = max(1, max($data['stok']));
    $langkah     = (int) ceil($maks / 5);   // selisih angka di sumbu Y
    $skala       = $langkah * 5;            // nilai tertinggi di sumbu Y
    $tinggiArea  = 200;                     // tinggi area grafik (piksel)
    $lebarSlot   = 420 / count($data['stok']);
    ?>
    <svg viewBox="0 0 500 260" class="grafik" role="img"
         aria-label="Diagram batang stok darah per golongan">

        <!-- garis bantu dan angka sumbu Y -->
        <?php for ($i = 0; $i <= 5; $i++): ?>
            <?php $y = 220 - ($i / 5 * $tinggiArea); ?>
            <line x1="50" y1="<?= $y ?>" x2="480" y2="<?= $y ?>" class="grid"/>
            <text x="44" y="<?= $y + 4 ?>" class="sumbu"><?= $i * $langkah ?></text>
        <?php endfor; ?>

        <!-- batang tiap golongan -->
        <?php $n = 0; ?>
        <?php foreach ($data['stok'] as $gol => $jumlah): ?>
            <?php
            $tinggi = $jumlah / $skala * $tinggiArea;
            $lebar  = $lebarSlot * 0.6;
            $x      = 55 + $n * $lebarSlot + $lebarSlot * 0.2;
            $y      = 220 - $tinggi;
            $tengah = $x + $lebar / 2;
            ?>
            <rect x="<?= round($x, 1) ?>" y="<?= round($y, 1) ?>"
                  width="<?= round($lebar, 1) ?>" height="<?= round($tinggi, 1) ?>"
                  rx="4" class="svg-<?= strtolower(statusStok($jumlah)) ?>">
                <title><?= $gol ?>: <?= $jumlah ?> kantong</title>
            </rect>
            <text x="<?= round($tengah, 1) ?>" y="<?= round($y - 6, 1) ?>" class="nilai"><?= $jumlah ?></text>
            <text x="<?= round($tengah, 1) ?>" y="240" class="label-gol"><?= $gol ?></text>
            <?php $n++; ?>
        <?php endforeach; ?>
    </svg>
    
    <p class="sub">Sumbu vertikal: jumlah kantong darah.</p>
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