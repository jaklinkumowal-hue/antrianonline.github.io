<?php

$id    = $_GET['id'];
$query = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE id='$id'");
$_POST  = mysqli_fetch_array($query);


$id = $_POST['id'];
$nama = $_POST['nama'];
$kt = $_POST['keterangan'];
$lk = $_POST['loket'];
$wa = $_POST['no_wa'];
$upc = $_POST['upc'];

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://api.fonnte.com/send',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array(
'target' => $wa,
'message' => "Status: Tunggu \n
Halo Bpk/Ibu ".$nama." Nasabah Pegadaian ".$upc."!

Silahkan menempati tempat duduk di dekat loket 2/Penaksir.
Karena sebentar lagi giliran anda..

Ket: ".$kt."

",'countryCode' => '62',),
  CURLOPT_HTTPHEADER => array(
    'Authorization: f9RbEEauu7VDijGWHt4n'
  ),
));



$response = curl_exec($curl);

curl_close($curl);
echo $response;

header('Location: index3.php?page=proses');
?>