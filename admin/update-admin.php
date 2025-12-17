<?php
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
    exit;
}
include "../conn.php";

// Ambil data dari form
$user_id   = $_POST['user_id'];
$username  = trim($_POST['username']);
$fullname  = trim($_POST['fullname']);
$password  = $_POST['password']; // password baru (bisa kosong)
$gambar_lama = $_POST['gambar_lama'] ?? ''; // kalau ada hidden field, tapi kita ambil dari DB nanti

// Validasi dasar
if (empty($username) || empty($fullname)) {
    echo "<script>alert('Username dan Fullname wajib diisi!'); window.history.back();</script>";
    exit;
}

// Cek apakah username sudah dipakai orang lain
$stmt = $koneksi->prepare("SELECT user_id FROM user WHERE username = ? AND user_id != ?");
$stmt->bind_param("si", $username, $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan oleh admin lain!'); window.history.back();</script>";
    exit;
}
$stmt->close();

// Handle upload gambar baru
$gambar = $gambar_lama; // default pakai yang lama
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['gambar']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Tipe file tidak diizinkan. Gunakan JPG, PNG, atau GIF.'); window.history.back();</script>";
        exit;
    }
    
    if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) { // max 2MB
        echo "<script>alert('Ukuran file maksimal 2MB!'); window.history.back();</script>";
        exit;
    }
    
    $new_filename = "img_admin_" . $user_id . "_" . time() . "." . $ext;
    $upload_path = "../admin/gambar_admin/" . $new_filename; 

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
        $gambar = "../admin/gambar_admin/" . $new_filename; // path relatif dari root
        
        // Hapus gambar lama kalau bukan default
        if (!empty($gambar_lama) && file_exists("../" . $gambar_lama) && $gambar_lama != "img/default.jpg") {
            unlink("../" . $gambar_lama);
        }
    } else {
        echo "<script>alert('Gagal upload gambar!'); window.history.back();</script>";
        exit;
    }
}

// Bangun query update
$fields = [];
$params = [];
$types = "";

if (!empty($password)) {
    $hash_password = password_hash($password, PASSWORD_DEFAULT);
    $fields[] = "password = ?";
    $params[] = $hash_password;
    $types .= "s";
}

$fields[] = "username = ?";
$fields[] = "fullname = ?";
$fields[] = "gambar = ?";
$params[] = $username;
$params[] = $fullname;
$params[] = $gambar;
$types .= "sss";

$params[] = $user_id;
$types .= "i";

$query = "UPDATE user SET " . implode(", ", $fields) . " WHERE user_id = ?";

$stmt = $koneksi->prepare($query);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    // Update session kalau yang diedit adalah user yang sedang login
    if ($user_id == $_SESSION['user_id']) {
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['gambar']   = $gambar;
    }
    
    echo "<script>alert('Data admin berhasil diperbarui!'); window.location='admin.php';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
}

$stmt->close();
?>