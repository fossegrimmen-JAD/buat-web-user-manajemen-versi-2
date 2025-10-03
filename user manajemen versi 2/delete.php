<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    // hapus data berdasarkan ID
    $sql = "DELETE FROM manajemen WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // setelah hapus, balik ke halaman utama
        header("Location: menu.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
