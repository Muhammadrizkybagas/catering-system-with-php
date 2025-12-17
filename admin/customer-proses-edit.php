<?php
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";

$kd_cus    = $_POST['kd_cus'];
$nama      = trim($_POST['nama']);
$alamat    = trim($_POST['alamat']);
$no_telp   = trim($_POST['no_telp']);
$username  = trim($_POST['username']);
$password  = $_POST['password'];

// Validasi
if (empty($nama) || empty($alamat) || empty($no_telp) || empty($username)) {
    echo "<script>alert('Semua field wajib diisi!'); history.back();</script>";
    exit;
}

// Cek username duplikat (kecuali diri sendiri)
$stmt = $koneksi->prepare("SELECT kd_cus FROM customer WHERE username = ? AND kd_cus != ?");
$stmt->bind_param("ss", $username, $kd_cus);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan customer lain!'); history.back();</script>";
    exit;
}

// Update query
$sql = "UPDATE customer SET nama = ?, alamat = ?, no_telp = ?, username = ?" . (!empty($password) ? ", password = ?" : "") . " WHERE kd_cus = ?";
$params = [$nama, $alamat, $no_telp, $username];
$types = "ssss";

if (!empty($password)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $params[] = $hash;
    $types .= "s";
}

$params[] = $kd_cus;
$types .= "s";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    echo "<script>alert('Data customer berhasil diperbarui!'); window.location='customer.php';</script>";
} else {
    echo "<script>alert('Gagal update data!'); history.back();</script>";
}
?>