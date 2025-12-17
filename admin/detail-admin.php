<?php 
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";

// Ambil ID admin dari URL
$kd = mysqli_real_escape_string($koneksi, $_GET['kd']);

// Query aman untuk ambil data admin
$stmt = $koneksi->prepare("SELECT user_id, username, fullname, gambar FROM user WHERE user_id = ?");
$stmt->bind_param("i", $kd);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Data admin tidak ditemukan!'); window.location='admin.php';</script>";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Admin</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="../dist/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
</head>
<body class="skin-blue">
    <?php include "../head.php"; // atau copy header seperti di file lain jika belum ada ?>

    <div class="wrapper row-offcanvas row-offcanvas-left">

        <aside class="right-side">
            <section class="content-header">
                <h1>Edit Profil Admin</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><a href="admin.php">Data Admin</a></li>
                    <li class="active">Edit Profil</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-user"></i> Form Edit Profil</h3>
                            </div>
                            <div class="panel-body">
                                <form action="update-admin.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="user_id" value="<?php echo $data['user_id']; ?>">

                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Fullname</label>
                                        <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($data['fullname']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Ganti Password (kosongkan jika tidak ingin ganti)</label>
                                        <input type="password" class="form-control" name="password" placeholder="Masukkan password baru">
                                    </div>

                                    <div class="form-group">
                                        <label>Foto Profil Saat Ini</label><br>
                                        <img src="<?php echo htmlspecialchars($data['gambar']); ?>" width="150" class="img-thumbnail"><br><br>
                                        <label>Ganti Foto Profil</label>
                                        <input type="file" name="gambar" accept="image/*">
                                        
                                    </div>

                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    <a href="admin.php" class="btn btn-warning">Kembali</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <script src="../dist/jquery.js"></script>
    <script src="../dist/js/bootstrap.min.js"></script>
    <script src="../js/AdminLTE/app.js"></script>
</body>
</html>