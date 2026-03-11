<?php
                if($_SESSION['level']=='Penaksir'){
                    include('penaksir/p_cht_wa_2.php');
                }
                else if($_SESSION['level']=='Kasir'){
                    include('kasir/k_cht_wa_2.php');
                }
                ?>