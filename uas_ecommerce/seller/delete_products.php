<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya penjual
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID produk
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: products.php");
    exit;
}

// Hapus produk
mysqli_query($conn, "DELETE FROM products WHERE id='$id'");

echo "<script>
    alert('Produk berhasil dihapus');
    window.location='products.php';
</script>";
