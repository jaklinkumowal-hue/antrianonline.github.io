                <?php 
                
                //Gadai
                $get5 = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE keterangan LIKE '%Gadai%' AND loket='Penaksir' AND upc='Paslaten' AND status='hadir'");
                $count5 = mysqli_num_rows($get5);

                //Ambil Barang
                $get6 = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE keterangan LIKE '%Ambil%' AND loket='Penaksir' AND upc='Paslaten' AND status='hadir'");
                $count6 = mysqli_num_rows($get6);
                
                // Total semua data
                $total = $count5 + $count6;
                
                // Cegah error pembagian nol
                if ($total > 0) {
                    $percentage5 = ($count5 / $total) * 100;
                    $percentage6 = ($count6 / $total) * 100;
                } else {
                    $percentage5 = 0;
                    $percentage6 = 0;
                }

                ?>
                <div class="sales">
                    <div class="status">
                        <div class="info">
                            <div class="call">
                            <h2>Gadai
                            </h2>
                            </div>
                            <h1><?=$count5;?></h1>
                                
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle class="circle-bg" cx="38" cy="38" r="36"></circle>
                                <circle cx="38" cy="38" r="36" stroke-dasharray="226.2" 
                            stroke-dashoffset="<?= 226.2 - (226.2 * $percentage5 / 100); ?>">></circle>
                            </svg>
                            <div class="percentage">
                                <p x="40" y="40"><?= round($percentage5); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="visits">
                    <div class="status">
                        <div class="info">
                            <h2>Ambil<i>0</i>Barang</h2>
                            <div class="calls">
                                    <h1><?=$count6;?></h1>
                                </div>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle class="circle-bg" cx="38" cy="38" r="36"></circle>
                                <circle cx="38" cy="38" r="36" stroke-dasharray="226.2"
                                stroke-dashoffset="<?= 226.2 - (226.2 * $percentage6 / 100); ?>"></circle>
                            </svg>
                            <div class="percentage">
                                <p  x="40" y="40"><?= round($percentage6); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>