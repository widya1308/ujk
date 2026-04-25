<?php
session_start();
include "data/menu.php";

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold text-white" href="#">🍽️ UMKM Food</a>

    <div class="ms-auto">
        <a href="menu.php" class="btn btn-light me-2">Menu</a>
        <a href="index.php" class="btn btn-warning">Home</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="text-white mb-4">🛒 Keranjang Belanja</h2>

    <?php if(empty($cart)): ?>
        <div class="alert alert-warning">Keranjang masih kosong</div>
    <?php else: ?>

        <div class="row">
            <!-- LIST ITEM -->
            <div class="col-md-8">
                <?php foreach($cart as $key => $id): 
                    foreach($menu as $m):
                        if($m['id'] == $id):
                            $total += $m['harga'];
                ?>
                <div class="cart-card d-flex justify-content-between align-items-center">
                    <div>
                        <h5><?= $m['nama'] ?></h5>
                        <p>Rp <?= number_format($m['harga']) ?></p>
                    </div>

                    <form method="post">
                        <input type="hidden" name="remove" value="<?= $key ?>">
                        <button class="btn-delete px-3 py-1">Hapus</button>
                    </form>
                </div>
                <?php endif; endforeach; endforeach; ?>
            </div>

            <!-- TOTAL -->
            <div class="col-md-4">
                <div class="total-box">
                    <h4>Total</h4>
                    <h2>Rp <?= number_format($total) ?></h2>

                    <a href="checkout.php" class="btn btn-light w-100 mt-3">
                        Checkout
                    </a>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

</body>
</html>

<?php
// Hapus item
if(isset($_POST['remove'])){
    unset($_SESSION['cart'][$_POST['remove']]);
    header("Location: cart.php");
}
?>