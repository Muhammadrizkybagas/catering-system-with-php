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
    <title>Data Customer</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="../dist/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
</head>
<body class="skin-blue">
    <!-- Header -->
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
        <!-- Sidebar -->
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

        <!-- Content -->
        <aside class="right-side">
            <section class="content-header">
                <h1>Data Customer <small>Administrator</small></h1>
                <ol class="breadcrumb">
                    <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Data Customer</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-lg-5">
                        <form action="customer.php" method="POST">
                            <div class="input-group">
                                <input type="text" name="qcari" class="form-control" placeholder="Cari nama, username, atau no telp..." autocomplete="off">
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-primary btn-flat">Cari</button>
                                    <a href="customer.php" class="btn btn-success btn-flat">Refresh</a>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
                <br>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-users"></i> Daftar Customer</h3>
                            </div>
                            <div class="panel-body">
                                <?php
                                // Query dengan prepared statement
                                $query = "SELECT kd_cus, nama, alamat, no_telp, username FROM customer";
                                $params = [];
                                $types = "";

                                if (isset($_POST['qcari']) && !empty(trim($_POST['qcari']))) {
                                    $search = "%" . trim($_POST['qcari']) . "%";
                                    $query .= " WHERE nama LIKE ? OR username LIKE ? OR no_telp LIKE ?";
                                    $params = [$search, $search, $search];
                                    $types = "sss";
                                }

                                $query .= " ORDER BY kd_cus DESC";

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
                                            <th><center>Kode</center></th>
                                            <th><center>Nama</center></th>
                                            <th><center>Alamat</center></th>
                                            <th><center>No Telp</center></th>
                                            <th><center>Username</center></th>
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
                                            <td><center><?php echo htmlspecialchars($data['kd_cus']); ?></center></td>
                                            <td><?php echo htmlspecialchars($data['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                                            <td><center><?php echo htmlspecialchars($data['no_telp']); ?></center></td>
                                            <td><center><?php echo htmlspecialchars($data['username']); ?></center></td>
                                            <td><center>
                                                <a class="btn btn-sm btn-primary" href="customer-edit.php?kd=<?php echo $data['kd_cus']; ?>" title="Edit">
                                                    <i class="glyphicon glyphicon-edit"></i>
                                                </a>
                                                <a class="btn btn-sm btn-danger" href="customer.php?kd=<?php echo $data['kd_cus']; ?>" 
                                                   onclick="return confirm('Yakin hapus customer <?php echo htmlspecialchars(addslashes($data['nama'])); ?>?');" title="Hapus">
                                                    <i class="glyphicon glyphicon-trash"></i>
                                                </a>
                                            </center></td>
                                        </tr>
                                        <?php } ?>
                                        <?php if ($result->num_rows == 0): ?>
                                        <tr><td colspan="7"><center>Tidak ada data customer.</center></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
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