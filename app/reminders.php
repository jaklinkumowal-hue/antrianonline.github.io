            <?php 
            $tgl = date("Y-m-d");
            function merubah_tanggal($tgl){
                $bulan = array (
                    1 => 'JANUARI',

                    'FEBRUARI',
                    'MARET',
                    'APRIL',
                    'MEI',
                    'JUNI',
                    'JULI',
                    'AGUSTUS',
                    'SEPTEMBER',
                    'OKTOBER',
                    'NOVEMBER',
                    'DESEMBER'
                );
                $pecahkan = explode('-', $tgl);
                return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
            }
            ?>
            
            <div class="clock">    
                <div class="header">
                    <h2>Date/Time</h2>
                    <span class="material-icons-sharp">
                        notifications_none
                    </span>
                </div>

                <div class="notification">
                    <div class="icon">
                        <span class="material-icons-sharp">
                        calendar_month
                        </span>
                    </div>
                    <div class="content">
                        <div class="info">
                            <div id="tgl_hari_ini">
                                <h2><i><?php echo merubah_tanggal($tgl) ?></h2>
                            </div>
                            
                            
                        </div>
                    </div>
                </div>

                <div class="notification deactive">
                    <div class="icon">
                        <span class="material-icons-sharp">
                        access_time
                        </span>
                    </div>
                    <div class="content" >
                        <div class="info">
                            <div id="jam_aktif">
                                <h2>
                                <label id="jam"></label> :
                                <label id="menit"></label> 
                                <label id="pm_am"></label>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<script type="text/javascript">
    window.setTimeout("jam_aktif()", 1000);
    function jam_aktif() {
    var jam_aktif = new Date();
        setTimeout("jam_aktif()", 1000);
        var jam = jam_aktif.getHours();
        var menit = jam_aktif.getMinutes();
        var detik = jam_aktif.getSeconds();

        //menampilkan am/pm
        if (jam<12) {
            document.getElementById("pm_am").innerHTML = "AM";
        }else if (jam>12) {
            document.getElementById("pm_am").innerHTML = "PM";
        }

        //memberikan angka 2 digit untuk 0-9 pada jam
        if (jam==0) {
            document.getElementById("jam").innerHTML = '0'+jam;
        }else if (jam<10) {
            document.getElementById("jam").innerHTML = '0'+jam;
        }else if (jam==10) {
            document.getElementById("jam").innerHTML = jam_aktif.getHours();
        }else if (jam>10) {
            document.getElementById("jam").innerHTML = jam_aktif.getHours();
        }

        //memberikan angka 2 digit untuk 0-9 pada menit
        if (menit==0) {
            document.getElementById("menit").innerHTML = '0'+menit;
        }else if (menit<10) {
            document.getElementById("menit").innerHTML = '0'+menit;
        }else if (menit==10) {
            document.getElementById("menit").innerHTML = jam_aktif.getMinutes();
        }else if (menit>10) {
            document.getElementById("menit").innerHTML = jam_aktif.getMinutes();
        }

        //memberikan angka 2 digit untuk 0-9 pada detik
        if (detik==0) {
            document.getElementById("detik").innerHTML = '0'+detik;
        }else if (detik<10) {
            document.getElementById("detik").innerHTML = '0'+detik;
        }else if (detik==10) {
            document.getElementById("detik").innerHTML = jam_aktif.getSeconds();
        }else if (detik>10) {
            document.getElementById("detik").innerHTML = jam_aktif.getSeconds();
        }

    }
</script>
