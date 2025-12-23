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

// Ambil data produk
$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id='$id'")
);

// Ambil kategori
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Proses update
if (isset($_POST['update'])) {

    $name        = trim($_POST['name']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);

    // Gambar
    $newImage = $_FILES['image']['name'];

    if ($newImage != '') {
        $tmp  = $_FILES['image']['tmp_name'];
        $path = "../uploads/" . $newImage;
        move_uploaded_file($tmp, $path);
        $imageName = $newImage;
    } else {
        $imageName = $product['image'];
    }

    mysqli_query($conn, "
        UPDATE products SET
            category_id = '$category_id',
            name        = '$name',
            price       = '$price',
            stock       = '$stock',
            description = '$description',
            image       = '$imageName'
        WHERE id = '$id'
    ");

    echo "<script>
        alert('Produk berhasil diupdate');
        window.location='products.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Edit Produk</span>
        <div>
            <a href="products.php" class="btn btn-secondary btn-sm me-2">
                Kembali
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
        <div class="card-header bg-warning">
            <h5 class="mb-0">Form Edit Produk</h5>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control"
                           value="<?= $product['name'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                            <option value="<?= $c['id'] ?>"
                                <?= ($product['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= $c['name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control"
                               value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control"
                               value="<?= $product['stock'] ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                              rows="3"><?= $product['description'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">
                        Biarkan kosong jika tidak ingin mengganti gambar
                    </small>
                </div>

                <button type="submit" name="update" class="btn btn-success">
                    Update Produk
                </button>

            </form>
        </div>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
