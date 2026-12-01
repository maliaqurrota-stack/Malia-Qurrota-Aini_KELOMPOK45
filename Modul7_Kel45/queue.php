<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Antrian PHP</title>
    <style>
        .queue-container {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }
        .queue-box {
            width: 50px;
            height: 50px;
            border: 2px solid black;
            display: inline-block;
            text-align: center;
            line-height: 50px;
            margin-right: 5px;
        }
        .queue-box-empty {
            background-color: white;
        }
        .queue-box-filled {
            background-color: lightgray;
        }
        button {
            margin-right: 10px;
        }
    </style>
</head>
<body>
 
<h1>Program Antrian PHP Modul 7 Kel 45</h1>
 
<form method="POST">
    <button type="submit" name="enqueue" value="enqueue">Tambahkan Nilai</button>
    <button type="submit" name="dequeue" value="dequeue">Hapus Nilai</button>
    <input type="text" name="value" placeholder="Nilai untuk Ditambahkan" />
</form>
 
<div class="queue-container">
    <h2>Antrian:</h2>
    <div style="margin-left: 10px;">
 
        <?php
        session_start();
 
        // Inisialisasi Queue menggunakan session
        if (!isset($_SESSION['queue'])) {
            $_SESSION['queue'] = [];
        }
 
        $maxSize = 10;
 
        // Operasi Enqueue
        if (isset($_POST['enqueue']) && !empty($_POST['value'])) {
            if (count($_SESSION['queue']) < $maxSize) {
                array_push($_SESSION['queue'], $_POST['value']);
            } else {
                echo "<p>Antrian penuh! Tidak dapat menambahkan lebih banyak nilai.</p>";
            }
        }
 
        // Operasi Dequeue
        if (isset($_POST['dequeue'])) {
            if (!empty($_SESSION['queue'])) {
                array_shift($_SESSION['queue']);
            } else {
                echo "<p>Antrian kosong! Tidak ada nilai yang dapat dihapus.</p>";
            }
        }
 
        // Menampilkan isi Queue
        for ($i = 0; $i < $maxSize; $i++) {
            if ($i < count($_SESSION['queue'])) {
                $value = $_SESSION['queue'][$i];
                echo "<div class='queue-box queue-box-filled'>{$value}</div>";
            } else {
                echo "<div class='queue-box queue-box-empty'></div>";
            }
        }
        ?>
 
    </div>
</div>
 
</body>
</html>
