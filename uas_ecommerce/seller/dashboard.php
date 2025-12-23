<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya penjual
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

// Data ringkasan
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$total_order  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Penjual</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Dashboard Penjual</span>
        <div>
            <span class="text-white me-3">
                Halo, <?= $_SESSION['name'] ?? 'Penjual'; ?>
            </span>
            <a href="../auth/logout.php" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin logout?')">
               Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3 shadow">
                <div class="card-body text-center">
                    <h5>Total Produk</h5>
                    <h2><?= $total_produk ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow">
                <div class="card-body text-center">
                    <h5>Total Transaksi</h5>
                    <h2><?= $total_order ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="products.php" class="btn btn-outline-primary">
            Kelola Produk
        </a>
        <a href="orders.php" class="btn btn-outline-success">
            Lihat Pesanan
        </a>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
