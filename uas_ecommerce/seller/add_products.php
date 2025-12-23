<?php
session_start();
include '../config/koneksi.php';

// Proteksi: hanya penjual
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data kategori
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Proses simpan produk
if (isset($_POST['simpan'])) {

    $name        = trim($_POST['name']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);

    // Validasi sederhana
    if ($name == '' || $price == '' || $stock == '' || $category_id == '') {
        $error = "Semua field wajib diisi!";
    } else {

        // Upload gambar
        $imageName = $_FILES['image']['name'];
        $tmp       = $_FILES['image']['tmp_name'];
        $path      = "../uploads/" . $imageName;

        if ($imageName != '') {
            move_uploaded_file($tmp, $path);
        } else {
            $imageName = "default.png";
        }

        // Simpan ke database
        mysqli_query($conn, "
            INSERT INTO products
            (category_id, name, price, stock, description, image)
            VALUES
            ('$category_id', '$name', '$price', '$stock', '$description', '$imageName')
        ");

        echo "<script>
            alert('Produk berhasil ditambahkan');
            window.location='products.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Tambah Produk</span>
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
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Tambah Produk</h5>
        </div>

        <div class="card-body">

            <?php if (isset($error)) { ?>
                <div class="alert alert-danger">
                    <?= $error ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Masukkan nama produk" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
                            <option value="<?= $c['id'] ?>">
                                <?= $c['name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control"
                               placeholder="Harga produk" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control"
                               placeholder="Stok tersedia" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                              rows="3" placeholder="Deskripsi produk"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" name="simpan" class="btn btn-success">
                    Simpan Produk
                </button>
            </form>

        </div>
    </div>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
