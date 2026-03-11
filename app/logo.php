<div class="toggle">
                <div class="logo">
                    <img src="image/logo_4.png">
                    <h2>Antrian<span class="success">Digital</span></h2>
                </div>
                <div class="close" id="close-btn">
                    <span class="material-icons-sharp">
                        close
                    </span>
                </div>
            </div>


            <?php
            if($_SESSION['level']=='Penaksir'){
                include('penaksir/penaksir.php');
            }
            else if($_SESSION['level']=='Kasir'){
                include('kasir/kasir.php');
            }
            else{
                include('admin/admin.php');
            }
            ?>