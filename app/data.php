                <?php include('analyses.php'); ?>
                <div class="recent-orders">
                <?php
                if($_SESSION['level']=='Penaksir'){
                    include('penaksir/p_data.php');
                }
                else if($_SESSION['level']=='Kasir'){
                    include('kasir/k_data.php');
                }
                ?>
            </div>