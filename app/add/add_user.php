<div class="body">
    <section class="containerr">
        <form method="POST" action="add/tmbh_user.php" class="form">
            <header>Tambah User</header>
            <div class="box">
                <div class="column">
                    <div class="input-box">
                        <input type="text" placeholder="Nama Lengkap" name="nama" required/>
                    </div>
                        
                    
                </div>
                <div class="column">
                    <div class="input-box">
                        <input type="text" placeholder="Username" name="username" required/>
                    </div>
                    <div class="input-box">
                        <input type="text" placeholder="Password" name="password" required/>
                    </div>
                </div>
                <div class="column">
                    <div class="select-box">
                        <select type="text" name="level" required>
                            <option value="" disabled selected hidden>Level</option>
                            <option value="Penaksir" id="Penaksir">Penaksir</option>
                            <option value="Kasir" id="Kasir">Kasir</option>
                        </select>
                    </div>
                    <div class="select-box">
                        <select type="text" name="penempatan" required>
                            <option value="" disabled selected hidden>penempatan</option >
                            <option value="Walian" id="Walian">Walian</option>
                            <option value="Paslaten" id="Paslaten">Paslaten</option>
                            <option value="Kamasi" id="Kamasi">Kamasi</option>
                            <option value="Matani" id="Matani">Matani</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit">Submit</button>
        </form>
    </section>
</div>