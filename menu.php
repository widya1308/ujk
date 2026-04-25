<?php
session_start();
include "data/menu.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold text-white" href="#">🍽️ UMKM Food</a>

    <div class="ms-auto">
        <a href="index.php" class="btn btn-light me-2">Home</a>
        <a href="cart.php" class="btn btn-success btn-cart">🛒 Keranjang</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
    <h2 class="title text-center mb-4">Daftar Menu</h2>

    <div class="row">
        <?php foreach($menu as $m): ?>
        <div class="col-md-3 mb-4">
            <div class="card menu-card">

                <!-- GAMBAR RANDOM -->
                <img src="https://source.unsplash.com/300x200/?food,<?= strtolower($m['nama']) ?>" class="menu-img">

                <div class="card-body text-center">
                    <h5><?= $m['nama'] ?></h5>
                    <p class="price">Rp <?= number_format($m['harga']) ?></p>

                    <form method="post">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <button name="add" class="btn btn-custom w-100">Tambah</button>
                    </form>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['add'])){
    $_SESSION['cart'][] = $_POST['id'];
    echo "<script>alert('Berhasil ditambahkan ke keranjang');</script>";
}
?>