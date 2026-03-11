<?php
require_once '../../conf/config.php';

// Ambil data dari form
$id = $_POST['id'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$uname = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass = mysqli_real_escape_string($koneksi, $_POST['password']);
$level = mysqli_real_escape_string($koneksi, $_POST['level']);
$penempatan = mysqli_real_escape_string($koneksi, $_POST['penempatan']);

// Jalankan query update
$query = "UPDATE tb_users 
          SET nama='$nama', 
              username='$uname',
              password='$pass',
              level='$level',
              penempatan='$penempatan' 
          WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    // Jika berhasil → arahkan ke halaman users dengan status sukses
    header('Location: ../index3.php?page=users&status=success');
    exit;
} else {
    // Jika gagal → arahkan ke halaman users dengan status error
    header('Location: ../index3.php?page=users&status=error');
    exit;
}
?>
