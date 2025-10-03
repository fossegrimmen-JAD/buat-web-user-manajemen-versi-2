<?php
include 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik        = $_POST['nik'];
    $email      = $_POST['email'];
    $company    = $_POST['company'];

    // upload foto
    $foto       = $_FILES['foto']['name'];
    $tmp_name   = $_FILES['foto']['tmp_name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($foto);

    // buat folder kalau belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // pindahkan file foto
    if (move_uploaded_file($tmp_name, $target_file)) {
        // simpan ke database
        $sql = "INSERT INTO manajemen (nik, email, foto, perusahaan) 
                VALUES ('$nik', '$email', '$target_file', '$company')";

        if ($conn->query($sql) === TRUE) {
             header("Location: menu.php");
        exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Upload foto gagal.";
    }
}
?>
