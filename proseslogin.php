<?php
session_start();
include "conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("Location: login.php?error=1"); // kosong
        exit;
    }

    // Query ke tabel user (untuk admin)
    $stmt = $koneksi->prepare("SELECT user_id, username, password, fullname, gambar FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $data['password']) || $data['password'] === sha1($password)) {
            // Login admin berhasil
            $_SESSION['user_id']   = $data['user_id'];
            $_SESSION['username']  = $data['username'];
            $_SESSION['fullname']  = $data['fullname'];
            $_SESSION['gambar']    = $data['gambar'];
            $_SESSION['login_admin'] = true; // tanda khusus admin login

            // Auto upgrade password lama ke bcrypt
            if ($data['password'] === sha1($password)) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update = $koneksi->prepare("UPDATE user SET password = ? WHERE user_id = ?");
                $update->bind_param("si", $new_hash, $data['user_id']);
                $update->execute();
                $update->close();
            }

            // Redirect ke dashboard admin
            header("Location: admin/index.php");
            exit;
        }
    }

    // Jika sampai sini → username/password salah
    header("Location: login.php?error=4");
    exit;
}

$stmt->close();
?>