<!DOCTYPE html>
<html lang="en">
<?php include "head.php"; ?>

<body>
    <?php include "header.php"; ?>

    <!-- start: Page Title -->
    <div id="page-title">
        <div id="page-title-inner">
            <div class="container">
                <h2><i class="ico-user ico-white"></i>Registrasi Customer Baru</h2>
            </div>
        </div>
    </div>
    <!-- end: Page Title -->

    <!--start: Wrapper-->
    <div id="wrapper">
        <div class="container">

            <?php
            include "conn.php"; // pastikan $koneksi sudah mysqli

            $error = $success = '';

            if (isset($_POST['input'])) {
                // Ambil dan bersihkan input
                $nama     = trim($_POST['nama']);
                $alamat   = trim($_POST['alamat']);
                $no_telp  = trim($_POST['no_telp']);
                $username = trim($_POST['username']);
                $password1 = $_POST['password'];

                // Validasi server-side sederhana
                if (empty($nama) || empty($alamat) || empty($no_telp) || empty($username) || empty($password1)) {
                    $error = "Semua field wajib diisi!";
                } elseif (strlen($password1) < 6) {
                    $error = "Password minimal 6 karakter!";
                } elseif (!preg_match("/^[0-9+\- ]+$/", $no_telp)) {
                    $error = "No telepon hanya boleh angka, spasi, +, atau -!";
                } else {
                    // Hash password yang benar dan aman
                    $password = password_hash($password1, PASSWORD_DEFAULT);

                    // Generate kode customer unik
                    $kd_cus = date("YmdHis") . rand(100, 999); // tambah random biar gak bentrok

                    // Cek apakah username sudah ada (ini yang benar, bukan nama!)
                    $stmt = $koneksi->prepare("SELECT username FROM customer WHERE username = ?");
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $stmt->store_result();

                    if ($stmt->num_rows > 0) {
                        $error = "Username sudah terdaftar! Silakan pilih yang lain.";
                    } else {
                        // Insert data dengan prepared statement (AMAN dari SQL Injection)
                        $insert = $koneksi->prepare("INSERT INTO customer (kd_cus, nama, alamat, no_telp, username, password) VALUES (?, ?, ?, ?, ?, ?)");
                        $insert->bind_param("ssssss", $kd_cus, $nama, $alamat, $no_telp, $username, $password);

                        if ($insert->execute()) {
                            $success = "Registrasi berhasil! Silakan <a href='index.html'>login</a> sebagai customer.";
                        } else {
                            $error = "Gagal menyimpan data. Coba lagi nanti.";
                        }
                        $insert->close();
                    }
                    $stmt->close();
                }
            }
            ?>

            <!-- Tampilkan pesan -->
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <div class="title"><h3>Form Registrasi</h3></div>
                <div class="hero-unit">
                    Harap isi form di bawah ini dengan lengkap dan benar sesuai identitas anda!<br>
                    Setelah berhasil, silakan login sebagai Customer.
                </div>

                <form role="form" id="formku" method="post" action="">
                    <table class="table table-hover">
                        <tr>
                            <td><label for="nama">Nama</label></td>
                            <td><input name="nama" type="text" class="required" minlength="3" id="nama" value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>" size="50" /></td>
                        </tr>
                        <tr>
                            <td><label for="alamat">Alamat</label></td>
                            <td><input name="alamat" type="text" class="required" minlength="5" id="alamat" value="<?php echo isset($alamat) ? htmlspecialchars($alamat) : ''; ?>" size="50" /></td>
                        </tr>
                        <tr>
                            <td><label for="no_telp">No Telepon</label></td>
                            <td><input name="no_telp" type="text" class="required" id="no_telp" value="<?php echo isset($no_telp) ? htmlspecialchars($no_telp) : ''; ?>" size="30" placeholder="Contoh: 08123456789" /></td>
                        </tr>
                        <tr>
                            <td><label for="username">Username</label></td>
                            <td><input name="username" type="text" class="required" minlength="4" id="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" size="30" /></td>
                        </tr>
                        <tr>
                            <td><label for="password">Password</label></td>
                            <td><input name="password" type="password" class="required" minlength="6" id="password" /></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <button type="submit" name="input" class="btn btn-sm btn-success">Submit</button>
                                &nbsp;<a href="index.php" class="btn btn-sm btn-warning">Kembali</a>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>

        </div>
    </div>

    <?php include "footer.php"; ?>

    <!-- JavaScript -->
    <script src="js/jquery-1.8.2.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/flexslider.js"></script>
    <script src="js/carousel.js"></script>
    <script src="js/jquery.cslider.js"></script>
    <script src="js/slider.js"></script>
    <script src="js/custom.js"></script>

    <script src="jquery.validate.js"></script>
    <script>
        $(document).ready(function(){
            $("#formku").validate({
                rules: {
                    password: { minlength: 6 }
                },
                messages: {
                    nama: "Nama wajib diisi minimal 3 karakter",
                    alamat: "Alamat wajib diisi minimal 5 karakter",
                    no_telp: "No telepon wajib diisi",
                    username: "Username wajib diisi minimal 4 karakter",
                    password: "Password wajib diisi minimal 6 karakter"
                }
            });
        });
    </script>

    <style type="text/css">
        label.error { color: red; padding-left: .5em; font-size: 12px; }
    </style>
</body>
</html>