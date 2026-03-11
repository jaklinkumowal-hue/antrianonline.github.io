<?php
session_start();
include('config.php');
$username =$_POST['username'];
$password =$_POST['password'];

$query = mysqli_query($koneksi,"SELECT * FROM tb_users WHERE username='$username' AND password='$password'");
if(mysqli_num_rows($query)==1){
    header('Location:../app/index3.php');
    $user = mysqli_fetch_array($query);
    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['level'] = $user['level'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['password'] = $user['password'];
    $_SESSION['penempatan'] = $user['penempatan'];
}
else if($username == '' || $password == ''){
    header('Location:../index.php?error=2') ;
}
else{
    header('Location:../index.php?error=1');
}
?>
