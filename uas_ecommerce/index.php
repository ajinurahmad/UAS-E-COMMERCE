<?php
include 'config/koneksi.php';
$query = mysqli_query($conn, "SELECT products.*, categories.name AS category 
FROM products 
JOIN categories ON products.category_id = categories.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce Sederhana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">TOKO ONLINE</a>
    <div>
      <a href="auth/login.php" class="btn btn-outline-light">Login</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Daftar Produk</h3>
    <div class="row">

        <?php while($row = mysqli_fetch_assoc($query)) { ?>
        <div class="col-md-3">
            <div class="card mb-4">
                <img src="uploads/<?= $row['image'] ?>" class="card-img-top">
                <div class="card-body">
                    <h5><?= $row['name'] ?></h5>
                    <p>Kategori: <?= $row['category'] ?></p>
                    <p class="text-success">Rp <?= number_format($row['price']) ?></p>
                    <a href="buyer/detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>
        <?php } ?>

    </div>
</div>

</body>
</html>
