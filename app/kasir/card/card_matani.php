                <?php 
                // Tebusan
                $get1 = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE keterangan='Tebusan' AND loket='Kasir' AND upc='Matani' AND status='hadir'");
                $count1 = mysqli_num_rows($get1);

                // Bayar Bunga
                $get2 = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE keterangan='Bayar Bunga' AND upc='Matani' AND loket='Kasir' AND status='hadir'");
                $count2 = mysqli_num_rows($get2);

                // Lainnya
                $get3 = mysqli_query($koneksi,"SELECT * FROM tb_antrian WHERE loket='Kasir' 
                    AND keterangan <> 'Tebusan' 
                    AND keterangan <> 'Bayar Bunga' 
                    AND upc='Matani' AND status='hadir'");
                $count3 = mysqli_num_rows($get3);

                // Total semua data
                $total = $count1 + $count2 + $count3;

                // Hitung persentase aman
                if ($total > 0) {
                    $percentage1 = ($count1 / $total) * 100;
                    $percentage2 = ($count2 / $total) * 100;
                    $percentage3 = ($count3 / $total) * 100;
                } else {
                    $percentage1 = 0;
                    $percentage2 = 0;
                    $percentage3 = 0;
                }
                ?>

                <div class="sales">
                    <div class="status">
                        <div class="info">
                            <div class="call">
                            <h2>Tebusan</h2>
                            </div>
                            <h1><?=$count1;?></h1>
                                
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle class="circle-bg" cx="38" cy="38" r="36"></circle>
                                <circle cx="38" cy="38" r="36" stroke-dasharray="226.2" 
                            stroke-dashoffset="<?= 226.2 - (226.2 * $percentage1 / 100); ?>">></circle>
                            </svg>
                            <div class="percentage">
                                <p x="40" y="40"><?= round($percentage1); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="visits">
                    <div class="status">
                        <div class="info">
                            <h2>Perpanjang</h2>
                            <div class="calls">
                                    <h1><?=$count2;?></h1>
                                </div>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle class="circle-bg" cx="38" cy="38" r="36"></circle>
                                <circle cx="38" cy="38" r="36" stroke-dasharray="226.2"
                                stroke-dashoffset="<?= 226.2 - (226.2 * $percentage2 / 100); ?>"></circle>
                            </svg>
                            <div class="percentage">
                                <p  x="40" y="40"><?= round($percentage2); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="searches">
                    <div class="status">
                        <div class="info">
                            <h2>Lainnya</h3>
                            <div class="callss">
                                    <h1><?=$count3;?></h1>
                                </div>
                        </div>
                        <div class="progresss">
                            <svg>
                                <circle class="circle-bg" cx="38" cy="38" r="36"></circle>
                                <circle cx="38" cy="38" r="36" stroke-dasharray="226.2"
                                stroke-dashoffset="<?= 226.2 - (226.2 * $percentage3 / 100); ?>"></circle>
                            </svg>
                            <div class="percentage">
                                <p x="40" y="40"><?= round($percentage3); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>