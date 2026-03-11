            
            <?php
            if($_SESSION['penempatan']=='Walian'){
                include('card/card_walian.php');
            }
            else if($_SESSION['penempatan']=='Paslaten'){
                include('card/card_paslaten.php');
            }
            else if($_SESSION['penempatan']=='Matani'){
                include('card/card_matani.php');
            }
            else{
                include('card/card_kamasi.php');
            }
            ?>