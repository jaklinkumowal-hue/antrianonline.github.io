                <?php
                if($_SESSION['level']=='Penaksir'){
                    include('penaksir/p_logo.php');
                }
                else if($_SESSION['level']=='Kasir'){
                    include('kasir/k_logo.php');
                }
                else{
                    include('admin/a_logo.php');
                }
                ?>