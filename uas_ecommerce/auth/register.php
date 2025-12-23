<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4>Registrasi Pembeli</h4>
            </div>
            <div class="card-body">
                <form action="proces_register.php" method="POST">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <!-- ROLE DIKUNCI PEMBELI -->
                    <input type="hidden" name="role" value="pembeli">

                    <button class="btn btn-success w-100">
                        Daftar
                    </button>
                </form>
            </div>
            <div class="card-footer text-center">
                Sudah punya akun? <a href="login.php">Login</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
