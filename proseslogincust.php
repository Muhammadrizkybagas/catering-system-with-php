<?php
session_start();
include "conn.php"; // conn.php ada di root, jadi langsung include

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: login.php?error=1");
    exit;
}

// Query ke tabel customer
$stmt = $koneksi->prepare("SELECT kd_cus, nama, username, password FROM customer WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $data = $result->fetch_assoc();

    // Support password lama (SHA1) dan baru (bcrypt)
    $password_correct = password_verify($password, $data['password']) || ($data['password'] === sha1($password));

    if ($password_correct) {
        // Login berhasil
        $_SESSION['kd_cus']       = $data['kd_cus'];
        $_SESSION['nama_cus']     = $data['nama'];
        $_SESSION['username_cus'] = $data['username'];
        $_SESSION['login_customer'] = true;

        // Auto upgrade password lama ke bcrypt (biar aman ke depan)
        if ($data['password'] === sha1($password)) {
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $koneksi->prepare("UPDATE customer SET password = ? WHERE kd_cus = ?");
            $update->bind_param("ss", $new_hash, $data['kd_cus']);
            $update->execute();
            $update->close();
        }

        header("Location: customer/profil.php"); // profil.php ada di folder customer
        exit;
    }
}

// Jika sampai sini → salah username/password
header("Location: login.php?error=4");
exit;
?>