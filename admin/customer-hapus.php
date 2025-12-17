<?php
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";

if (!isset($_GET['kd'])) {
    echo "<script>alert('Kode tidak valid!'); window.location='customer.php';</script>";
    exit;
}

$kd = $_GET['kd'];

$stmt = $koneksi->prepare("DELETE FROM customer WHERE kd_cus = ?");
$stmt->bind_param("s", $kd);

if ($stmt->execute()) {
    echo "<script>alert('Customer berhasil dihapus!'); window.location='customer.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus customer!'); window.location='customer.php';</script>";
}
?>