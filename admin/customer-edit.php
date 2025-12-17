<?php 
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";

// Ambil kode customer
if (!isset($_GET['kd'])) {
    echo "<script>alert('Kode customer tidak valid!'); window.location='customer.php';</script>";
    exit;
}

$kd = $_GET['kd'];

$stmt = $koneksi->prepare("SELECT kd_cus, nama, alamat, no_telp, username FROM customer WHERE kd_cus = ?");
$stmt->bind_param("s", $kd);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Customer tidak ditemukan!'); window.location='customer.php';</script>";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="../dist/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
</head>
<body class="skin-blue">
    <!-- Header & Sidebar sama -->
    <header class="header">
        <a href="index.php" class="logo">Administrator</a>
        <nav class="navbar navbar-static-top" role="navigation">
            <a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
            </a>
            <div class="navbar-right">
                <ul class="nav navbar-nav">
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="glyphicon glyphicon-user"></i>
                            <span><?php echo htmlspecialchars($_SESSION['fullname']); ?> <i class="caret"></i></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="user-header bg-light-blue">
                                <img src="<?php echo htmlspecialchars($_SESSION['gambar']); ?>" class="img-circle" alt="User Image" />
                                <p><?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
                            </li>
                            <?php include "menu1.php"; ?>
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="edit-admin.php?kd=<?php echo $_SESSION['user_id']; ?>" class="btn btn-default btn-flat">Profil</a>
                                </div>
                                <div class="pull-right">
                                    <a href="../logout.php" class="btn btn-default btn-flat" onclick="return confirm('Yakin keluar?');">Keluar</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="wrapper row-offcanvas row-offcanvas-left">
        <?php include "menu.php"; // sidebar ?>

        <aside class="right-side">
            <section class="content-header">
                <h1>Edit Customer</h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><a href="customer.php">Customer</a></li>
                    <li class="active">Edit</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-user"></i> Form Edit Customer</h3>
                            </div>
                            <div class="panel-body">
                                <form action="customer-proses-edit.php" method="POST">
                                    <input type="hidden" name="kd_cus" value="<?php echo $data['kd_cus']; ?>">

                                    <div class="form-group">
                                        <label>Kode Customer</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['kd_cus']); ?>" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="3" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>No Telepon</label>
                                        <input type="text" name="no_telp" class="form-control" value="<?php echo htmlspecialchars($data['no_telp']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Ganti Password (kosongkan jika tidak ingin ganti)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Password baru">
                                    </div>

                                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                    <a href="customer.php" class="btn btn-warning">Kembali</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</body>
</html>