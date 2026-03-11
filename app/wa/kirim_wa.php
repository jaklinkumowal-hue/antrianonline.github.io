<?php


                if($_SESSION['level']=='Penaksir'){
                    include('penaksir/p_cht_wa.php');
                }
                else if($_SESSION['level']=='Kasir'){
                    include('kasir/k_cht_wa.php');
                }
                ?>