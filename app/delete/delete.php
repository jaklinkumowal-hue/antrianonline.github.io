<?php
include('../../conf/config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "DELETE FROM tb_users WHERE id='$id'");

    if ($query) {
        // ✅ arahkan ke index3.php di folder yang sama
        header('Location: ../index3.php?page=users&status=success_delete');
        exit;
    } else {
        header('Location: ../index3.php?page=users&status=error_delete');
        exit;
    }
} else {
    header('Location: ../index3.php?page=users&status=error_delete');
    exit;
}
?>
