<?php
include('../conf/config.php');

if(!isset($_GET['kode'])){
    die("Kode QR tidak ditemukan");
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// Cek data antrian
$sql = "SELECT * FROM tb_antrian 
        WHERE qr_code='$kode' 
        AND status='belum_hadir' 
        LIMIT 1";

$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 0){
    die("QR Code tidak valid atau sudah digunakan");
}

$data = mysqli_fetch_array($query);

// Update status ke HADIR
$update = mysqli_query($koneksi, "
    UPDATE tb_antrian 
    SET status='hadir',
        waktu_hadir = NOW()
    WHERE id = '".$data['id']."'
");

if(!$update){
    die("Gagal update status");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scan Berhasil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{
            font-family: Arial;
            text-align: center;
            padding: 40px;
            background: #f2f2f2;
        }
        .box{
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        h1{ color: green; }
    </style>
</head>
<body>

<div class="box">
    <h1>✅ VERIFIKASI BERHASIL</h1>
    <p><b>Nama:</b> <?= $data['nama']; ?></p>
    <p><b>Loket:</b> <?= $data['loket']; ?></p>
    <p><b>Waktu Hadir:</b> <?= date('d-m-Y H:i:s'); ?> WIB</p>

    <hr>

    <p>Nasabah telah resmi masuk antrian</p>
</div>

</body>
</html>
