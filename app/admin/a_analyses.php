                <?php 
                
                //Total Kasir
                $get8 = mysqli_query($koneksi,"SELECT * FROM tb_users WHERE level='Kasir'");
                $count8 = mysqli_num_rows($get8);

                //Total Penaksir
                $get9 = mysqli_query($koneksi,"SELECT * FROM tb_users WHERE level='Penaksir'");
                $count9 = mysqli_num_rows($get9);

                //Total User
                $get10 = mysqli_query($koneksi,"SELECT * FROM tb_users WHERE level='Admin'");
                $count10 = mysqli_num_rows($get10);
                
                ?>
                <div class="sales">
                    <div class="status">
                        <div class="info">
                            <h2>Total Kasir</h3>
                            <div class="callss">
                                    <h1><?=$count8;?></h1>
                                </div>
                        </div>
                    </div>
                </div>

                <div class="visits">
                    <div class="status">
                        <div class="info">
                            <h2>Total Penaksir</h3>
                            <div class="callss">
                                    <h1><?=$count9;?></h1>
                                </div>
                        </div>
                    </div>
                </div>

                <div class="searches">
                    <div class="status">
                        <div class="info">
                            <h2>Total Admin</h3>
                            <div class="callss">
                                    <h1><?=$count10;?></h1>
                                </div>
                        </div>
                    </div>
                </div>
