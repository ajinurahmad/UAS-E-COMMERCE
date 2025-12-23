<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya pembeli
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../auth/login.php");
    exit;
}

// Search & filter
$search   = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT products.*, categories.name AS category_name
        FROM products
        JOIN categories ON products.category_id = categories.id
        WHERE products.name LIKE '%$search%'";

if ($category != '') {
    $sql .= " AND category_id='$category'";
}

$products   = mysqli_query($conn, $sql);
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pembeli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Toko Online</span>
        <div>
            <span class="text-white me-3">
                Halo, <?= $_SESSION['name'] ?? 'Pembeli'; ?>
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

    <form method="GET" class="row mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari produk..." value="<?= $search ?>">
        </div>

        <div class="col-md-4">
            <select name="category" class="form-control">
                <option value="">Semua Kategori</option>
                <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                    <option value="<?= $c['id'] ?>" 
                        <?= ($category == $c['id']) ? 'selected' : '' ?>>
                        <?= $c['name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Cari</button>
        </div>
    </form>

    <div class="row">
        <?php while ($p = mysqli_fetch_assoc($products)) { ?>
            <div class="col-md-3">
                <div class="card mb-4 shadow-sm">
                    <div class="card-body text-center">
                        <h5><?= $p['name'] ?></h5>
                        <p class="text-muted"><?= $p['category_name'] ?></p>
                        <h6 class="text-success">
                            Rp <?= number_format($p['price']) ?>
                        </h6>
                        <a href="cart.php?id=<?= $p['id'] ?>" 
                           class="btn btn-success btn-sm mt-2">
                           Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
