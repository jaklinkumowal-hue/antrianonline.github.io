<div class="analyse">
            <?php
            if($_SESSION['level']=='Penaksir'){
                include('penaksir/p_analyses.php');
            }
            else if($_SESSION['level']=='Kasir'){
                include('kasir/k_analyses.php');
            }
            else{
                include('admin/a_analyses.php');
            }
            ?>
</div>