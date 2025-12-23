<?php
session_start();
include '../config/koneksi.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<div class="container mt-4">
    <h3>Checkout</h3>

    <table class="table table-bordered">
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
        </tr>

        <?php foreach ($cart as $id => $qty) {
            $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id='$id'"));
            $subtotal = $p['price'] * $qty;
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $p['name'] ?></td>
            <td><?= $qty ?></td>
            <td>Rp <?= number_format($subtotal) ?></td>
        </tr>
        <?php } ?>
    </table>

    <h4>Total: Rp <?= number_format($total) ?></h4>

    <form method="POST">
        <button name="order" class="btn btn-primary">Pesan Sekarang</button>
    </form>

    <?php
    if (isset($_POST['order'])) {
        mysqli_query($conn, "INSERT INTO orders VALUES (NULL,'$_SESSION[user_id]',NOW(),'$total','Menunggu')");
        $order_id = mysqli_insert_id($conn);

        foreach ($cart as $id => $qty) {
            $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id='$id'"));
            mysqli_query($conn, "INSERT INTO order_details VALUES (NULL,'$order_id','$id','$qty','$p[price]')");
        }

        unset($_SESSION['cart']);
        echo "<script>alert('Pesanan berhasil');</script>";
    }
    ?>
</div>

</body>
</html>
