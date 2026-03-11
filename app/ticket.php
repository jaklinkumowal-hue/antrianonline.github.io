
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian Digital</title>
    <link rel="icon" href="image/logo_6.png">

    <link rel="stylesheet" href="css/ticket.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="fonts/remixicon.css">
</head>

<body>
<span class="main_bg"></span>

<div class="container">

<header>
    <div class="brandLogo">
        <span>PT. Pegadaian (PERSERO) CP Tomohon</span>
    </div>
</header>

<section class="userProfile card">
    <div class="profile">
        <figure>
            <img src="image/logo_6.png" width="250" height="250">
        </figure>
    </div>
</section>

<?php
include('../conf/config.php');


$nama = $_GET['nama'];
$wa   = $_GET['nowa'];
$upc  = $_GET['upc'];
$lk   = $_GET['loket'];

/*
LOGIKA BARU:
- HANYA ambil data yang status = belum_hadir
- Customer BELUM masuk antrian
*/
$sql = "
    SELECT * FROM tb_antrian
    WHERE nama = '$nama'
    AND no_wa = '$wa'
    ORDER BY tanggal_daftar DESC
    LIMIT 1
";

$query = mysqli_query($koneksi, $sql);

if(!$query){
    die(mysqli_error($koneksi));
}

if(mysqli_num_rows($query) == 0){
    die("Data tidak ditemukan");
}


$user = mysqli_fetch_array($query); // ← INI YANG KURANG
$posisi = 0;

if ($user['status'] == 'hadir') {

    $id_user = $user['id'];
    $loket   = $user['loket'];
    $upc     = $user['upc'];

    // Hitung jumlah antrian HADIR sebelum dia
    $qPosisi = mysqli_query($koneksi, "
        SELECT COUNT(*) AS total
        FROM tb_antrian
        WHERE status='hadir'
        AND loket='$loket'
        AND upc='$upc'
        AND id <= '$id_user'
    ");

    $rPosisi = mysqli_fetch_assoc($qPosisi);
    $posisi  = $rPosisi['total'];
}


if($user){
?>

<section class="userDetails card">
    <div class="userName">
        <h1 class="name"><?php echo $user['nama']; ?></h1>
        <div class="map">
            <i class="ri-map-pin-fill ri"></i>
            <span>Tanggal : <?php echo $user['tanggal_daftar']; ?></span>
        </div>
        <p>Pegadaian UPC <?php echo $user['upc']; ?></p>

        <?php if ($user['status'] == 'belum_hadir'): ?>

    <p style="color:red;font-weight:bold;margin-top:10px;">
        Status : Belum Hadir
    </p>

    <?php else: ?>

        <p style="color:green;font-weight:bold;margin-top:10px;">
            Status : Hadir
        </p>

        <div style="
            margin-top:20px;
            padding:15px;
            background:#e6fff2;
            border-radius:12px;
            text-align:center;
        ">
            <h2 style="margin:0;color:#0f5132;">
                🔔 Nomor Antrian Anda Saat Ini
            </h2>
            <h1 style="font-size:48px;margin:10px 0;color:#198754;">
                <?= $posisi; ?>
            </h1>
            <p>Silakan menunggu panggilan</p>
        </div>

    <?php endif; ?>

    </div>

    <br>

    <div class="work">
        <div class="primary">
            <h1>LOKET :</h1>
            <p><?php echo $user['loket']; ?></p>
        </div>

        <div class="secondary">
            <h1>KETERANGAN :</h1>
            <p><?php echo $user['keterangan']; ?></p>
        </div>
    </div>

   <?php if ($user['status'] == 'belum_hadir'): ?>
    <!-- ===== QR CODE ===== -->
    <div style="text-align:center;margin-top:30px;">
        <h3>QR Code Antrian</h3>
        <?php
            $link_qr = "http://192.168.1.19/admin_dash_V04_rvs_03/app/scan_satpam.php?kode=".$user['qr_code'];
        ?>

        <img 
            src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($link_qr); ?>" 
            alt="QR Code Antrian"
        >

        <p style="margin-top:10px;">
            Silakan tunjukkan QR Code ini kepada petugas keamanan Pegadaian
        </p>
    </div>
    <?php endif; ?>


</section>

<?php } ?>

<?php include('get_harga_emas.php'); ?>

<section class="timeline_about card">
    <div class="tabs">
        <ul>
            <li class="timeline">
                <i class="ri-eye-fill ri"></i>
                <span>Informasi Layanan</span>
            </li>
        </ul>
        <?php include('info_2.php'); ?>
    </div>

    <br>

    <div class="contact_Info">
        <h1 class="heading">Tentang Kami</h1>
        <ul>
            <li class="phone">
                <?php
                $query = mysqli_query($koneksi,"SELECT * FROM tb_upc WHERE upc='$upc'");
                $u = mysqli_fetch_array($query);
                ?>
                <h1 class="label">WhatsApp UPC <?php echo $u['upc']; ?>:</h1>
                <span class="info"><?php echo $u['no_wa']; ?></span>
            </li>

            <br>

            <li class="address">
                <h1 class="label">Alamat:</h1>
                <span class="info">
                    <?php echo $u['jalan']; ?><br>
                    <?php echo $u['alamat']; ?>
                </span>
            </li>
        </ul>
    </div>
</section>

</div>
</body>
</html>
