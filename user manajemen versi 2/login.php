<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $nik      = $_POST['nik'] ?? '';

    if (empty($username) || empty($password) || empty($nik)) {
        die("Semua field harus diisi!");
    }

    $sql = "SELECT * FROM users WHERE username='$username' AND nik='$nik'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Kalau password disimpan dengan password_hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['nik']      = $user['nik'];
            header("Location: biodata.php"); 
            exit;
        } else {
            echo "❌ Password salah!";
        }

        // Kalau password disimpan tanpa hash:
        // if ($password === $user['password']) { ... }

    } else {
        echo "❌ User tidak ditemukan!";
    }
}
?>
