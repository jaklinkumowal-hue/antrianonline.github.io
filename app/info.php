
<div class="recent-orders">

<div class="body">
    <section class="containerr">
        <form method="POST" action="add/tmbh_info.php" class="form" enctype="multipart/form-data">
            <header>UPLOAD INFORMATION BANNER</header>
            <div class="box">
                <div class="column">
                    <div class="input-box">
                        <input type="text" placeholder="keterangan" name="keterangan" required/>
                    </div>
                </div>
                <div class="column">
                    <div class="input-box">
                        <input type="file" accept="image/png, image/jpeg, image/jpg" name="image" required/>
                    </div>
                </div>
            </div>
            <button type="submit" name="add" value="Upload">Submit</button>
        </form>
    </section>
</div>

</div>

<?php

    $select = mysqli_query($koneksi, "SELECT * FROM tb_information");
                
?>
<div class="recent-orders">
    <h2>Upload List</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Information</th>
                            <th>Post</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php        
                        
                            $count = 1;
                            $query = mysqli_query($koneksi,"SELECT * FROM tb_information"); 
                            while($user = mysqli_fetch_array($query)){
                        
                        ?>
                        <tr>
                        <th scope="row"><?= $count++; ?></th>
                        <td>
                            <div class="img-box-small">
                                <img src="uploaded_img/<?php echo $user['image']; ?>" height="40" center alt="">
                            </div>
                        </td>
                        <td><?php echo $user['keterangan'];?></td>
                        <td><?php echo $user['tanggal'];?></td>
                        <td>
                            <div class="icon-circle">
                                <a href="delete/delete_info.php?id=<?php echo $user['id'];?>" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="close-btnn"><i class="fas fa-trash"></i></a>
                                
                                <span class="overlay"></span>
                            </div>

                        </td>
                        </tr>
                        
                        <?php }?>
                    </tbody>
                </table>
                
                <a href="#">Show All</a>
</div>