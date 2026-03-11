<?php
include('../../conf/config.php');

$nama = $_POST['nama'];
$wa   = $_POST['no_wa'];
$kt   = $_POST['keterangan'];
$lk   = $_POST['loket'];
$upc  = $_POST['upc'];

// kode unik QR
$kode_qr = uniqid('QR');

// status awal
$status = 'belum_hadir';

// simpan ke DB
mysqli_query($koneksi,"
INSERT INTO tb_antrian 
(nama,no_wa,keterangan,loket,upc,qr_code,status)
VALUES
('$nama','$wa','$kt','$lk','$upc','$kode_qr','$status')
");

// arahkan ke ticket
header("Location: ../ticket.php?nowa=$wa&nama=$nama&upc=$upc&loket=$lk");
