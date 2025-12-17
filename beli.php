<?php
session_start(); // untuk keranjang session
include "conn.php";

// Ambil semua produk
$stmt = $koneksi->prepare("SELECT kode, nama, harga, gambar FROM produk ORDER BY kode DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<style>
    .btn-cart{
        margin-top: 1rem;
    }
</style>

<?php include "head.php"; ?>
<body>
    <?php include "header.php"; ?>

    <div id="page-title">
        <div id="page-title-inner">
            <div class="container">
                <h2><i class="ico-food ico-white"></i> Pesan Makanan</h2>
            </div>
        </div>
    </div>


    <div id="wrapper">
        <div class="container">

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="text-right btn-cart">
                <a href="checkout.php" class="btn btn-success btn-lg">
                    Lihat Keranjang (<?php echo count($_SESSION['cart']); ?> item)
                </a>
            </div>
        <?php endif; ?>

            <div class="title"><h3>Pilih Menu Makanan</h3></div>

            <div class="row">
                <?php while ($p = $result->fetch_assoc()): ?>
                <div class="span4">
                    <div class="thumbnail">
                        <img src="admin/<?php echo htmlspecialchars($p['gambar']); ?>" alt="<?php echo htmlspecialchars($p['nama']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="caption">
                            <h4><?php echo htmlspecialchars($p['nama']); ?></h4>
                            <p><strong>Harga: Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></strong></p>
                            <form action="add-to-cart.php" method="post">
                                <input type="hidden" name="kode" value="<?php echo $p['kode']; ?>">
                                <input type="hidden" name="nama" value="<?php echo htmlspecialchars($p['nama']); ?>">
                                <input type="hidden" name="harga" value="<?php echo $p['harga']; ?>">
                                <div class="input-group">
                                    <input type="number" name="qty" value="1" min="1" class="form-control" style="width: 80px;">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-primary">Pesan</button>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

        </div>

    </div>

    <?php include "footer.php"; ?>
    <script src="js/jquery-1.8.2.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>