<?php
session_start();
include "conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $qty = (int)$_POST['qty'];

    if ($qty < 1) $qty = 1;

    // Tambah ke session cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$kode])) {
        $_SESSION['cart'][$kode]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$kode] = [
            'nama' => $nama,
            'harga' => $harga,
            'qty' => $qty
        ];
    }

    echo "<script>alert('Ditambahkan ke keranjang!'); window.location='beli.php';</script>";
}
?>