<?php
session_start();

// Proses pesan error
$error = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] == '1') {
        $error = "Username dan password wajib diisi!";
    } elseif ($_GET['error'] == '4') {
        $error = "Username atau password salah!";
    } elseif ($_GET['error'] == 'akses') {
        $error = "Silakan login terlebih dahulu!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catering Jawir by Bagas - Login Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="signin.css" rel="stylesheet">
</head>
<body background="img/swirl_pattern.png">
    <div class="container mt-5">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center" role="alert">
                <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="form-signin mx-auto p-4 bg-light rounded shadow" style="max-width: 400px;" method="post" action="proseslogincust.php">
            <h2 class="text-center mb-4 text-danger">Login Customer</h2>
            
            <div class="mb-3">
                <input name="username" type="text" class="form-control" placeholder="Username" required autofocus autocomplete="off">
            </div>
            
            <div class="mb-3">
                <input name="password" type="password" class="form-control" placeholder="Password" required autocomplete="off">
            </div>
            
            <button class="btn btn-lg btn-danger w-100" type="submit">Sign In</button>
            
            <div class="text-center mt-3">
                <p>Belum punya akun? <a href="register.php" class="text-decoration-none">Daftar di sini</a></p>
            </div>
        </form>
    </div>

    <!-- Modal Contact -->
    <div class="modal fade" id="contact" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Contact Us</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless">
                        <tr><td>No Telepon</td><td>:</td><td>0812 345 678</td></tr>
                        <tr><td>E-mail</td><td>:</td><td><a href="mailto:jawircatering@gmail.com">jawircatering@gmail.com</a></td></tr>
                        <tr><td>Website</td><td>:</td><td><a href="https://jawircatering.com" target="_blank">jawircatering.com</a></td></tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <h6>Copyright &copy; 2025 <a href="#" data-bs-toggle="modal" data-bs-target="#contact">Rizky Bagas</a></h6>
    </div>
</body>
</html>