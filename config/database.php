<?php
$conn = new mysqli("localhost", "root", "", "umkm_food");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>