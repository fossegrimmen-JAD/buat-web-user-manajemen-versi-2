<?php
$host = "localhost";       // host database
$user = "root";            // username MySQL XAMPP (default root)
$pass = "";                // password MySQL (default kosong di XAMPP)
$db   = "user_manajemen"; // nama database kamu di phpMyAdmin

// koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// jalankan session agar bisa dipakai di semua halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
