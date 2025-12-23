<?php
session_start();
include '../config/koneksi.php';

// Proteksi penjual
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Kelola Produk</span>
        <div>
            <!-- ✅ BUTTON DASHBOARD -->
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2">
                Dashboard
            </a>

            <!-- (Opsional) LOGOUT -->
            <a href="../auth/logout.php"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin logout?')">
               Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- BUTTON TAMBAH PRODUK -->
    <a href="add_products.php" class="btn btn-success mb-3">
        + Tambah Produk
    </a>

    <table class="table table-bordered table-striped">
        <tr class="table-dark text-center">
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while($p = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $p['name'] ?></td>
            <td>Rp <?= number_format($p['price']) ?></td>
            <td class="text-center"><?= $p['stock'] ?></td>
            <td class="text-center">
                <a href="edit_products.php?id=<?= $p['id'] ?>" 
                   class="btn btn-warning btn-sm">
                   Edit
                </a>
                <a href="delete_products.php?id=<?= $p['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus produk?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
