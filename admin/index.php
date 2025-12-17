<?php 
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin Catering</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="../dist/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="//code.ionicframework.com/ionicons/1.5.2/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/morris/morris.css" rel="stylesheet" type="text/css" />
    <link href="../css/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <link href="../css/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />
    <link href="../css/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <link href="../css/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
</head>
<body class="skin-blue">
    <!-- Header -->
    <header class="header">
        <a href="index.php" class="logo">Administrator</a>
        <nav class="navbar navbar-static-top" role="navigation">
            <a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </a>
            <div class="navbar-right">
                <ul class="nav navbar-nav">
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="glyphicon glyphicon-user"></i>
                            <span><?php echo $_SESSION['fullname']; ?> <i class="caret"></i></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="user-header bg-light-blue">
                                <img src="<?php echo $_SESSION['gambar']; ?>" class="img-circle" alt="User Image" />
                                <p><?php echo $_SESSION['fullname']; ?></p>
                            </li>
                            <?php
                            $timeout = 10; // 10 menit
                            $logout_redirect_url = "../index.php";
                            $timeout = $timeout * 60;
                            if (isset($_SESSION['start_time'])) {
                                $elapsed_time = time() - $_SESSION['start_time'];
                                if ($elapsed_time >= $timeout) {
                                    session_destroy();
                                    echo "<script>alert('Session Anda Telah Habis!'); window.location = '$logout_redirect_url'</script>";
                                }
                            }
                            $_SESSION['start_time'] = time();
                            ?>
                            <?php include "menu1.php"; // Asumsi menu1.php ada, kalau tidak ada bisa dihapus ?>
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="detail-admin.php?hal=edit&kd=<?php echo $_SESSION['user_id']; ?>" class="btn btn-default btn-flat">Profil</a>
                                </div>
                                <div class="pull-right">
                                    <a href="../logout.php" class="btn btn-default btn-flat" onclick="return confirm('Apakah Anda Akan Keluar?');">Keluar</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="wrapper row-offcanvas row-offcanvas-left">
        <!-- Sidebar -->
        <aside class="left-side sidebar-offcanvas">
            <section class="sidebar">
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?php echo $_SESSION['gambar']; ?>" class="img-circle" alt="User Image" style="border: 2px solid #3C8DBC;" />
                    </div>
                    <div class="pull-left info">
                        <p>Selamat Datang,<br><?php echo $_SESSION['fullname']; ?></p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                    </div>
                </div>
                <?php include "menu.php"; // Pastikan file menu.php ada ?>
            </section>
        </aside>

        <!-- Content -->
        <aside class="right-side">
            <section class="content-header">
                <h1>Dashboard <small>Administrator</small></h1>
                <ol class="breadcrumb">
                    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Dashboard</li>
                </ol>
            </section>

            <section class="content">
                <!-- Stat Boxes -->
                <div class="row">
                    <!-- Produk -->
                    <div class="col-lg-6 col-xs-6">
                        <?php
                        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM produk");
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $total = $res->fetch_assoc()['total'];
                        ?>
                        <div class="small-box bg-aqua">
                            <div class="inner"><h3><?php echo $total; ?></h3><p>Jumlah Produk</p></div>
                            <div class="icon"><span class="glyphicon glyphicon-tag"></span></div>
                            <a href="produk.php" class="small-box-footer">Lihat Detail <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <!-- Customer -->
                    <!-- <div class="col-lg-4 col-xs-6">
                        <?php
                        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM customer");
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $total = $res->fetch_assoc()['total'];
                        ?>
                        <div class="small-box bg-yellow">
                            <div class="inner"><h3><?php echo $total; ?></h3><p>Customer</p></div>
                            <div class="icon"><span class="glyphicon glyphicon-user"></span></div>
                            <a href="customer.php" class="small-box-footer">Lihat Detail <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div> -->

                    <!-- Admin -->
                    <div class="col-lg-6 col-xs-6">
                        <?php
                        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM user");
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $total = $res->fetch_assoc()['total'];
                        ?>
                        <div class="small-box bg-red">
                            <div class="inner"><h3><?php echo $total; ?></h3><p>Admin</p></div>
                            <div class="icon"><span class="glyphicon glyphicon-lock"></span></div>
                            <a href="admin.php" class="small-box-footer">Lihat Detail <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Produk Terbaru -->
                    <section class="col-lg-7 connectedSortable">
                        <div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-tag"></i> Produk Terbaru</h3></div>
                            <div class="panel-body">
                                <?php
                                $stmt = $koneksi->prepare("SELECT kode, nama, harga FROM produk ORDER BY kode DESC LIMIT 5");
                                $stmt->execute();
                                $hasil = $stmt->get_result();
                                ?>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th><center>No</center></th>
                                            <th><center>Kode</center></th>
                                            <th><center>Produk</center></th>
                                            <th><center>Harga</center></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 0; while ($data = $hasil->fetch_assoc()) { $no++; ?>
                                        <tr>
                                            <td><center><?php echo $no; ?></center></td>
                                            <td><center><?php echo htmlspecialchars($data['kode']); ?></center></td>
                                            <td><?php echo htmlspecialchars($data['nama']); ?></td>
                                            <td><center>Rp. <?php echo number_format($data['harga'], 0, ",", "."); ?></center></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <div class="text-right">
                                    <a href="produk.php" class="btn btn-sm btn-primary">Menu Produk <i class="fa fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Admin Terbaru -->
                    <section class="col-lg-5 connectedSortable">
                        <div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><i class="fa fa-user"></i> Admin Terbaru</h3></div>
                            <div class="panel-body">
                                <?php
                                $stmt = $koneksi->prepare("SELECT user_id, username, fullname FROM user ORDER BY user_id DESC LIMIT 5");
                                $stmt->execute();
                                $hasil = $stmt->get_result();
                                ?>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th><center>No</center></th>
                                            <th><center>Username</center></th>
                                            <th><center>Fullname</center></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 0; while ($data = $hasil->fetch_assoc()) { $no++; ?>
                                        <tr>
                                            <td><center><?php echo $no; ?></center></td>
                                            <td><center><a href="detail-admin.php?hal=edit&kd=<?php echo $data['user_id']; ?>"><span class="glyphicon glyphicon-user"></span> <?php echo htmlspecialchars($data['username']); ?></a></center></td>
                                            <td><center><?php echo htmlspecialchars($data['fullname']); ?></center></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <div class="text-right">
                                    <a href="admin.php" class="btn btn-sm btn-info">Menu Admin <i class="fa fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </section>
        </aside>
    </div>

    <!-- Scripts -->
    <script src="../dist/jquery.js"></script>
    <script src="../dist/js/bootstrap.min.js"></script>
    <script src="../js/jquery-ui.core.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="../js/plugins/morris/morris.min.js"></script>
    <script src="../js/plugins/sparkline/jquery.sparkline.min.js"></script>
    <script src="../js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="../js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="../js/plugins/jqueryKnob/jquery.knob.js"></script>
    <script src="../js/plugins/daterangepicker/daterangepicker.js"></script>
    <script src="../js/plugins/datepicker/bootstrap-datepicker.js"></script>
    <script src="../js/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
    <script src="../js/plugins/iCheck/icheck.min.js"></script>
    <script src="../js/AdminLTE/app.js"></script>
    <script src="../js/AdminLTE/dashboard.js"></script>
    <script src="../js/AdminLTE/demo.js"></script>
</body>
</html>