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
    <title>Halaman Admin</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="../dist/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="//code.ionicframework.com/ionicons/1.5.2/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/morris/morris.css" rel="stylesheet" type="text/css" />
    <link href="../css/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <link href="../css/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />
    <link href="../css/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <link href="../css/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="datatables/dataTables.bootstrap.css"/>
</head>
<body class="skin-blue">
    <!-- Header (sama seperti sebelumnya, saya ringkas) -->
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
                            <?php
                            $timeout = 10 * 60;
                            if (isset($_SESSION['start_time'])) {
                                $elapsed = time() - $_SESSION['start_time'];
                                if ($elapsed >= $timeout) {
                                    session_destroy();
                                    echo "<script>alert('Session habis!'); window.location='../index.php';</script>";
                                    exit;
                                }
                            }
                            $_SESSION['start_time'] = time();
                            ?>
                            <?php include "menu1.php"; ?>
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="detail-admin.php?hal=edit&kd=<?php echo $_SESSION['user_id']; ?>" class="btn btn-default btn-flat">Profil</a>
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
        <aside class="left-side sidebar-offcanvas">
            <section class="sidebar">
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?php echo htmlspecialchars($_SESSION['gambar']); ?>" class="img-circle" alt="User Image" style="border: 2px solid #3C8DBC;" />
                    </div>
                    <div class="pull-left info">
                        <p>Selamat Datang,<br><?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                    </div>
                </div>
                <?php include "menu.php"; ?>
            </section>
        </aside>

        <aside class="right-side">
            <section class="content-header">
                <h1>Admin <small>Administrator</small></h1>
                <ol class="breadcrumb">
                    <li><a href="#"><i class="fa fa-dashboard"></i> Admin</a></li>
                    <li class="active">Data Admin</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-lg-4">
                        <form action="admin.php" method="POST">
                            <input type="text" class="form-control" name="qcari" placeholder="Cari berdasarkan Username atau Fullname" autocomplete="off" />
                            <br>
                            <button type="submit" class="btn btn-sm btn-primary">Cari Data</button>
                            <a href="admin.php" class="btn btn-sm btn-success">Refresh</a>
                        </form>
                    </div>
                </div>
                <br>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-user"></i> Data Admin</h3>
                            </div>
                            <div class="panel-body">
                                <?php
                                // Query aman dengan prepared statement
                                $query = "SELECT user_id, username, fullname FROM user";
                                $params = [];
                                $types = "";

                                if (isset($_POST['qcari']) && !empty(trim($_POST['qcari']))) {
                                    $search = "%" . trim($_POST['qcari']) . "%";
                                    $query .= " WHERE fullname LIKE ? OR username LIKE ?";
                                    $params = [$search, $search];
                                    $types = "ss";
                                }

                                $query .= " ORDER BY user_id DESC";

                                $stmt = $koneksi->prepare($query);
                                if ($params) {
                                    $stmt->bind_param($types, ...$params);
                                }
                                $stmt->execute();
                                $result = $stmt->get_result();
                                ?>

                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th><center>No</center></th>
                                            <th><center>Username</center></th>
                                            <th><center>Fullname</center></th>
                                            <th><center>Tools</center></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        while ($data = $result->fetch_assoc()) { 
                                        ?>
                                        <tr>
                                            <td><center><?php echo $no++; ?></center></td>
                                            <td><center><?php echo htmlspecialchars($data['username']); ?></center></td>
                                            <td><center>
                                                <a href="detail-admin.php?hal=edit&kd=<?php echo $data['user_id']; ?>">
                                                    <span class="glyphicon glyphicon-user"></span> <?php echo htmlspecialchars($data['fullname']); ?>
                                                </a>
                                            </center></td>
                                            <td><center>
                                                <a class="btn btn-sm btn-primary" title="Edit" href="edit-admin.php?hal=edit&kd=<?php echo $data['user_id']; ?>">
                                                    <span class="glyphicon glyphicon-edit"></span>
                                                </a>
                                                <a class="btn btn-sm btn-danger" title="Hapus" href="hapus-admin.php?hal=hapus&kd=<?php echo $data['user_id']; ?>"
                                                   onclick="return confirm('Yakin hapus admin <?php echo htmlspecialchars(addslashes($data['fullname'])); ?>?');">
                                                    <span class="glyphicon glyphicon-trash"></span>
                                                </a>
                                            </center></td>
                                        </tr>
                                        <?php } ?>
                                        <?php if ($result->num_rows == 0): ?>
                                        <tr><td colspan="4"><center>Tidak ada data admin.</center></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <div class="text-right">
                                    <a href="input-admin.php" class="btn btn-sm btn-warning">
                                        Tambah Admin <i class="fa fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <!-- Scripts (sama) -->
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