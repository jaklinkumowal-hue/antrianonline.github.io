            <?php
            if($_SESSION['penempatan']=='Walian'){
                include('card/p_card_walian.php');
            }
            else if($_SESSION['penempatan']=='Paslaten'){
                include('card/p_card_paslaten.php');
            }
            else if($_SESSION['penempatan']=='Matani'){
                include('card/p_card_matani.php');
            }
            else{
                include('card/p_card_kamasi.php');
            }
            ?>