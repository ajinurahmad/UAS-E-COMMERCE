<?php
session_start();
include '../config/koneksi.php';

$email    = trim($_POST['email']);
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];

    if ($user['role'] === 'penjual') {
        header("Location: ../seller/dashboard.php");
        exit;
    } else {
        header("Location: ../buyer/index.php");
        exit;
    }

} else {
    echo "<script>alert('Email atau Password salah');window.location='login.php'</script>";
}
