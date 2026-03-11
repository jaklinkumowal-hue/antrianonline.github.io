<?php
include('../../conf/config.php');
$nama = $_POST['nama'];
$penempatan = $_POST['penempatan'];
$uname = $_POST['username'];
$pass  = $_POST['password'];
$level = $_POST['level'];

$query = mysqli_query($koneksi,"INSERT INTO `tb_users` (`nama`,`penempatan`,`username`,`password`,`level`) VALUES('$nama','$penempatan','$uname','$pass','$level')");
header("Location: ../index3.php?page=users");
?>