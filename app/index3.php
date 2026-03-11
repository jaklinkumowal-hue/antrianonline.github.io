<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
if(!$_SESSION['nama']){
  header('Location: ../index3.php?session=expired');
}
include('header.php'); 
include('../conf/config.php'); 
?>
<body>

    <div class="container">
        <!-- Sidebar Section -->
        <aside>
            <?php include('logo.php'); ?>
        </aside>
        <!-- End of Sidebar Section -->

        <!-- Main Content -->
        <main>
            <h1>Dashboard</h1>
            
            <?php 
                if (isset($_GET['page'])){
                    if ($_GET['page']=='dashboard'){
                        include('dashboard.php');
                    }
                    else if($_GET['page']=='users'){
                        include('admin/recent_orders.php');
                    }
                    else if($_GET['page']=='analytics'){
                        include('analyses.php');
                    }
                    else if($_GET['page']=='data'){
                        include('data.php');
                    }
                    else if($_GET['page']=='info'){
                        include('info.php');
                    }
                    else if($_GET['page']=='add-user'){
                        include('add/add_user.php');
                    }
                    else if($_GET['page']=='get-ready'){
                        include('wa/kirim_wa.php');
                    }
                    else if($_GET['page']=='calling'){
                        include('wa/kirim_wa2.php');
                    }
                    else if($_GET['page']=='proses'){
                        include('proses/proses.php');
                    }
                    else if($_GET['page']=='proses2'){
                        include('proses/proses3.php');
                    }
                    else if($_GET['page']=='edit-data'){
                        include('edit/edit.php');
                    }
                    else if($_GET['page']=='update-user'){
                        include('app/update/update_user.php');
                    }
                    else{
                        include('not_found.php');
                    }
                }
            ?>
        </main>
        <!-- End of Main Content -->

        <!-- Right Section -->
        <div class="right-section">
            <div class="nav">
                <?php include('nav.php'); ?>
                <?php include('session_menu.php'); ?>
            </div>

            <div class="user-profile">
                <?php include('user_profile.php'); ?>
            </div>

            <div class="reminders">
                <?php include('reminders.php'); ?>
            </div>
        </div>

    </div>

    <script defer src="js/main.js"></script>
    <script src="js/index.js"></script>

    <!-- ✅ SweetAlert Notification -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Cek parameter "status" dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    if (status === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Diperbarui!',
            text: 'Data pengguna telah diperbarui dengan sukses.',
            background: '#f0fff5',
            color: '#004d2b',
            confirmButtonColor: '#009c5c',
            showConfirmButton: false,
            timer: 2200,
            position: 'center'
        });
    } else if (status === 'error') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memperbarui!',
            text: 'Terjadi kesalahan saat menyimpan data.',
            background: '#fff5f5',
            color: '#5a0000',
            confirmButtonColor: '#d33',
            showConfirmButton: false,
            timer: 2500,
            position: 'center'
        });
    } else if (status === 'success_delete') {
        Swal.fire({
            icon: 'success',
            title: 'Data Dihapus!',
            text: 'Data pengguna berhasil dihapus.',
            background: '#f0fff5',
            color: '#004d2b',
            confirmButtonColor: '#009c5c',
            showConfirmButton: false,
            timer: 2200,
            position: 'center'
        });
    } else if (status === 'error_delete') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menghapus!',
            text: 'Terjadi kesalahan saat menghapus data.',
            background: '#fff5f5',
            color: '#5a0000',
            confirmButtonColor: '#d33',
            showConfirmButton: false,
            timer: 2500,
            position: 'center'
        });
    }

    // Bersihkan URL setelah popup muncul
    if (status) {
        setTimeout(() => {
            const url = new URL(window.location.href);
            url.searchParams.delete('status');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }, 2300);
    }
    </script>
    <!-- ✅ End SweetAlert Notification -->

</body>
</html>
