<?php
include '../config/koneksi.php';

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$password = $_POST['password'];
$role     = 'pembeli';

// Cek email sudah terdaftar atau belum
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Email sudah terdaftar!');
        window.location='register.php';
    </script>";
    exit;
}

// Hash password
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database
mysqli_query($conn, "
    INSERT INTO users (name, email, password, role)
    VALUES ('$name', '$email', '$hashPassword', '$role')
");

echo "<script>
    alert('Registrasi berhasil, silakan login');
    window.location='login.php';
</script>";
