<?php
// Query utama
$query = mysqli_query($koneksi,"SELECT id, nama, keterangan, upc, no_wa 
                                FROM tb_antrian 
                                WHERE upc='Walian' AND loket='Kasir' AND status='hadir'
                                ORDER BY waktu_hadir ASC"); 

$antrian = [];
while($row = mysqli_fetch_array($query)){
    $antrian[] = $row;
}
?>

<style>
/* Warna Pegadaian */
:root {
    --pegadaian-hijau: #007E33;   /* hijau tua */
    --pegadaian-lime: #A7D129;    /* hijau muda */
}

/* ========================= */
/* Jarak judul dan tabel */
h4 {
    margin-top: 20px;  
    margin-bottom: 10px;
}

/* Tabel Antrian Selanjutnya */
table#antrian-selanjutnya {
    border-collapse: separate; 
    border-spacing: 0 2px;  

}

/* Tabel Antrian Selanjutnya */
table#antrian-saatini {
    border-collapse: separate; 
    border-spacing: -30px 2px; 
    padding: 2px; 

}



/* Center badge */
td.status-cell {
    text-align: center;
}

/* Badge status */
.status-menunggu,
.status-bersiap {
    display: inline-block;
    font-weight: bold;
    font-size: 14px;
    border-radius: 8px;
    width: 100px;       
    text-align: center;
    text-decoration: none;
    transition: 0.3s;
    padding: 4px -6;    
}

/* Menunggu */
.status-menunggu {
    color: var(--pegadaian-hijau);
    background-color: rgba(167, 209, 41, 0.15);
}

/* Bersiap */
.status-bersiap {
    color: #fff !important;
    background-color: var(--pegadaian-hijau);
    text-decoration: none !important;
}
.status-bersiap:hover {
    background-color: #006628;
}

/* ===================== */
/* TABEL UMUM & SELANJUTNYA */
/* ===================== */
table, th, td, tr {
    border-collapse: collapse;
    font-size: 13px;      
    margin-top: 5px;  
}

table th, table td {
    padding: 5px 6px;
   
}

table th:nth-child(1),
table td:nth-child(1) {
    width: 30px;   
    padding: 4px;
}

table th:nth-child(5),
table td:nth-child(5) {
    width: 110px;  
}
h4{
    margin-left: 10px;
}
</style>

<!-- ===================== -->
<!-- TABEL 1: ANTRIAN NOMOR 1 -->
<!-- ===================== -->
<h4>Antrian Saat Ini</h4>
<table border="1" id="antrian-saatini">
   
    </thead>
    <tbody>
        <?php if(!empty($antrian)) { 
            $user = $antrian[0]; 
        ?>
        <tr>
            <th scope="row">1</th>
            <td><?= $user['nama']; ?></td>
            <td><?= $user['keterangan']; ?></td>
            <td><?= $user['no_wa']; ?></td>
            <td>
                <div class="icon-circle">
                    <a href="index3.php?page=calling&&id=<?= $user['id']; ?>" class="call"><i class="fas fa-volume-up"></i></a>
                    <a href="delete/hapus_data.php?id=<?= $user['id']; ?>" onclick="return confirm('Data Akan Dihapus Dari Daftar Antrian! Selesai?')" class="close-btn"><i class="fas fa-check"></i></a>
                </div>
            </td>
        </tr>
        <?php } else { ?>
        <tr><td colspan="5" align="center">Belum ada antrian</td></tr>
        <?php } ?>
    </tbody>
</table>

<!-- ===================== -->
<!-- TABEL 2: ANTRIAN SELANJUTNYA -->
<!-- ===================== -->
<h4>Antrian Selanjutnya</h4>
<table border="1" id="antrian-selanjutnya">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Keterangan</th>
            <th>Nomor WA</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        
        <?php 
        if(count($antrian) > 1){
            for($i=1; $i<count($antrian); $i++){
                $user = $antrian[$i];

                if($i == 1){
                    $status = '<a href="index3.php?page=get-ready&&id='.$user['id'].'" class="status-bersiap">Bersiap</a>';
                } else {
                    $status = '<span class="status-menunggu">Menunggu</span>';
                }
        ?>
        <tr>
            <th scope="row"><?= $i+1; ?></th>
            <td><?= $user['nama']; ?></td>
            <td><?= $user['keterangan']; ?></td>
            <td><?= $user['no_wa']; ?></td>
            <td class="status-cell"><?= $status; ?></td>
        </tr>
        <?php }} else { ?>
        <tr><td colspan="5" align="center">Tidak ada antrian berikutnya</td></tr>
        <?php } ?>
    </tbody>
</table>
