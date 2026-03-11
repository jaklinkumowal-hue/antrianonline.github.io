            <?php
            if($_SESSION['penempatan']=='Walian'){
                include('data/p_data_walian.php');
            }
            else if($_SESSION['penempatan']=='Paslaten'){
                include('data/p_data_paslaten.php');
            }
            else if($_SESSION['penempatan']=='Matani'){
                include('data/p_data_matani.php');
            }
            else{
                include('data/p_data_kamasi.php');
            }
            ?>