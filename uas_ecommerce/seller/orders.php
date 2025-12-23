<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya penjual
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data pesanan
$orders = mysqli_query($conn, "
    SELECT orders.*, users.name AS buyer_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.order_date DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Pesanan Pembeli</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2">
                Dashboard
            </a>
            <a href="../auth/logout.php" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin logout?')">
               Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Pesanan</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pembeli</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($orders) > 0) { ?>
                    <?php while ($o = mysqli_fetch_assoc($orders)) { ?>
                    <tr>
                        <td class="text-center"><?= $o['id'] ?></td>
                        <td><?= $o['buyer_name'] ?></td>
                        <td class="text-center"><?= $o['order_date'] ?></td>
                        <td class="text-end">
                            Rp <?= number_format($o['total']) ?>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">
                                <?= $o['status'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button 
                                class="btn btn-sm btn-info"
                                data-bs-toggle="collapse"
                                data-bs-target="#detail<?= $o['id'] ?>">
                                Lihat
                            </button>
                        </td>
                    </tr>

                    <!-- DETAIL PESANAN -->
                    <tr class="collapse" id="detail<?= $o['id'] ?>">
                        <td colspan="6">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-secondary text-center">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $details = mysqli_query($conn, "
                                    SELECT order_details.*, products.name
                                    FROM order_details
                                    JOIN products ON order_details.product_id = products.id
                                    WHERE order_details.order_id = '$o[id]'
                                ");

                                while ($d = mysqli_fetch_assoc($details)) {
                                    $subtotal = $d['price'] * $d['quantity'];
                                ?>
                                    <tr>
                                        <td><?= $d['name'] ?></td>
                                        <td class="text-end">
                                            Rp <?= number_format($d['price']) ?>
                                        </td>
                                        <td class="text-center"><?= $d['quantity'] ?></td>
                                        <td class="text-end">
                                            Rp <?= number_format($subtotal) ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada pesanan
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
