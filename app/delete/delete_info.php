<?php
include('../../conf/config.php');
$id = $_GET['id'];

$query = mysqli_query($koneksi,"DELETE FROM tb_information WHERE id='$id'");
header('Location: ../index3.php?page=info');
?>