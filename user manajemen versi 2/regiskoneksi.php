<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik      = $_POST['nik'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nik, username, password) VALUES ('$nik', '$username', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "User berhasil didaftarkan. Silakan <a href='index.php'>Login</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
