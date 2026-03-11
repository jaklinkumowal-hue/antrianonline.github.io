<style>
.card-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin: 0 auto;
    max-width: 1200px;
}

.card {
    border: 1px solid #ddd;
    border-radius: 0.25rem;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card-img-top {
    width: 100%;
    height: 200px;
    object-fit: cover;
    cursor: pointer;
}

.card-body {
    padding: 1rem;
    background-color: #fff;
}

.card-title {
    font-size: 1.1rem;
    margin: 0;
    text-align: center;
}

/* ===== Popup Style ===== */
.modal {
    display: none; 
    position: fixed; 
    z-index: 1000; 
    padding-top: 60px; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.8);
}

.modal-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    animation: zoom 0.3s ease;
}

@keyframes zoom {
    from {transform: scale(0.7);} 
    to {transform: scale(1);}
}

.close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.close:hover {
    color: #bbb;
}
</style>

<?php
$query = mysqli_query($koneksi, "SELECT * FROM tb_information");
?>
<div class="card-container">
    <?php while($user = mysqli_fetch_array($query)) { 
        $modalId = "modal" . $user['id']; // ID unik tiap popup
    ?>
    <div class="card">
        <img src="uploaded_img/<?php echo $user['image']; ?>" 
             class="card-img-top" 
             alt="<?php echo $user['keterangan']; ?>" 
             onclick="openModal('<?php echo $modalId; ?>')">
        <div class="card-body">
            <h5 class="card-title"><?php echo $user['keterangan']; ?></h5>
        </div>
    </div>

    <!-- Popup -->
    <div id="<?php echo $modalId; ?>" class="modal" onclick="closeModal(event, '<?php echo $modalId; ?>')">
        <span class="close" onclick="closeModal(event, '<?php echo $modalId; ?>')">&times;</span>
        <img class="modal-content" src="uploaded_img/<?php echo $user['image']; ?>">
    </div>
    <?php } ?>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = "block";
}

function closeModal(event, id) {
    if (event.target.classList.contains('modal') || event.target.classList.contains('close')) {
        document.getElementById(id).style.display = "none";
    }
}
</script>
