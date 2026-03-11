<?php
require_once '../conf/config.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data user berdasarkan ID
$result = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id='$id'");
$data = mysqli_fetch_assoc($result);
?>

<div class="body">
    <section class="containerr">
        <form method="post" action="update/update_user.php" class="form">
            <header>Edit User</header>
            <div class="box">
                <div class="column">
                    <div class="input-box">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        <input type="text" name="nama" placeholder="Masukkan Nama Lengkap" value="<?php echo $data['nama']; ?>" required />
                    </div>
                    <div class="input-box">
                        <input type="text" name="penempatan" placeholder="Masukkan Penempatan" value="<?php echo $data['penempatan']; ?>" required />
                    </div>
                </div>
                <div class="column">
                    <div class="input-box">
                        <input type="text" name="username" placeholder="Masukkan Username" value="<?php echo $data['username']; ?>" required />
                    </div>
                    <div class="input-box">
                        <input type="text" name="password" placeholder="Masukkan Password" value="<?php echo $data['password']; ?>" required />
                    </div>
                </div>
                <div class="column">
                    <div class="select-box">
                        <select name="level" required>
                            <option value="<?php echo $data['level']; ?>" selected><?php echo $data['level']; ?></option>
                            <option value="Admin">Admin</option>
                            <option value="Penaksir">Penaksir</option>
                            <option value="Kasir">Kasir</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit">Submit</button>
        </form>
    </section>
</div>
