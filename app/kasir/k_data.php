
            <?php
            if($_SESSION['penempatan']=='Walian'){
                include('data/data_walian.php');
            }
            else if($_SESSION['penempatan']=='Paslaten'){
                include('data/data_paslaten.php');
            }
            else if($_SESSION['penempatan']=='Matani'){
                include('data/data_matani.php');
            }
            else{
                include('data/data_kamasi.php');
            }
            ?>