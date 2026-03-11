                <?php include('analyses.php'); ?>
                <div class="recent-orders">
                <h2>Data User</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Level</th>
                            <th>Penempatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 1;
                        $query = mysqli_query($koneksi,"SELECT * FROM tb_users");
                        while($user = mysqli_fetch_array($query)){
                        
                        ?>
                        <tr>
                        <td scope="row"><?= $count++; ?></td>
                        <td><?php echo $user['nama'];?></td>
                        <td><?php echo $user['username'];?></td>
                        <td><?php echo $user['password'];?></td>
                        <td><?php echo $user['level'];?></td>
                        <td><?php echo $user['penempatan'];?></td>
                        <td>
                        <div class="icon-circle">
                            <a href="index3.php?page=edit-data&& id=<?php echo $user['id'];?>" class="call"><i class="fas fa-edit"></i></a>
                            <a href="delete/delete.php?id=<?php echo $user['id'];?>" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="close-btnn"><i class="fas fa-trash"></i></a>
                        </div>
                        </td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
                <a href="#">Show All</a>
            </div>