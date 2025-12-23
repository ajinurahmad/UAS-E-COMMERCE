<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../auth/login.php");
    exit;
}

// Tambah kategori
if (isset($_POST['simpan'])) {
    $name = trim($_POST['name']);
    if ($name != '') {
        mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Kelola Kategori</h3>

    <form method="POST" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control"
                   placeholder="Nama kategori" required>
        </div>
        <div class="col-md-2">
            <button name="simpan" class="btn btn-success">
                Tambah
            </button>
        </div>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
        </tr>
        <?php $no=1; while($c=mysqli_fetch_assoc($categories)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $c['name'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
