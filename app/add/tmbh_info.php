<?php

    @include '../../conf/config.php';

    if(isset($_POST['add'])){

    $name = $_POST['keterangan'];
    $product_image = $_FILES['image']['name'];
    $product_image_tmp_name = $_FILES['image']['tmp_name'];
    $product_image_folder = '../uploaded_img/'.$product_image;
    
    if(empty($name) || empty($product_image)){
        $message[] = 'please fill out all';
    }else {
        $insert = "INSERT INTO tb_information(keterangan, image) VALUES('$name', '$product_image')";
        $upload = mysqli_query($koneksi,$insert);
        if($upload){
        move_uploaded_file($product_image_tmp_name, $product_image_folder);
        header('location: ../index3.php?page=info');
    }else{
        $$message[] = 'please fill out all!'; 
    }
    }

    };



    ?>

    <?php

    if(isset($message)){
    foreach($message as $message){
        echo '<span class="message">'.$message.'</span>';
    }
    }

    ?>