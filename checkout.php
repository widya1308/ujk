<?php
session_start();
include "config/database.php";
include "data/menu.php";

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold text-white" href="#">🍽️ UMKM Food</a>
</nav>

<div class="container mt-4">
    <h2 class="text-white mb-4">💳 Checkout</h2>

    <div class="row">

        <!-- FORM -->
        <div class="col-md-6">
            <div class="checkout-card">
                <h4>Data Pelanggan</h4>

                <form method="post">
                    <input type="text" name="nama" placeholder="Nama Lengkap" class="form-control mb-3" required>
                    <textarea name="alamat" placeholder="Alamat Lengkap" class="form-control mb-3" required></textarea>

                    <button name="submit" class="btn btn-checkout w-100">
                        Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="col-md-6">
            <div class="summary-box">
                <h4>Ringkasan Pesanan</h4>
                <hr>

                <?php foreach($cart as $id): 
                    foreach($menu as $m):
                        if($m['id'] == $id):
                            $total += $m['harga'];
                ?>
                    <p><?= $m['nama'] ?> - Rp <?= number_format($m['harga']) ?></p>
                <?php endif; endforeach; endforeach; ?>

                <hr>
                <h3>Total: Rp <?= number_format($total) ?></h3>
            </div>
        </div>

    </div>
</div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
    $nama = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);

    if(empty($nama) || empty($alamat)){
        echo "<script>alert('Data tidak boleh kosong');</script>";
    } else {
        $conn->query("INSERT INTO orders (nama, alamat, total) VALUES ('$nama','$alamat','$total')");
        session_destroy();

        echo "<script>alert('Pesanan berhasil!');window.location='index.php';</script>";
    }
}
?>