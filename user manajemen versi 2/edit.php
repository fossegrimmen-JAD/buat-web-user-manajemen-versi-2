<?php
include 'koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM manajemen WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik = $_POST['nik'];
    $email = $_POST['email'];
    $perusahaan = $_POST['perusahaan'];

    // upload foto baru jika ada
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
        $foto = $target_file;
    } else {
        $foto = $user['foto'];
    }

    $sql = "UPDATE manajemen 
            SET nik='$nik', email='$email', perusahaan='$perusahaan', foto='$foto', updated_at=NOW() 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: menu.php"); // kembali ke halaman utama
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="edit.css">
</head>
<body>
  <h2>Edit Data User</h2>
  <form action="" method="post" enctype="multipart/form-data">
    <label>NIK:</label>
    <input type="text" name="nik" value="<?= $user['nik'] ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br>

    <label>Perusahaan:</label>
    <input type="text" name="perusahaan" value="<?= $user['perusahaan'] ?>" required><br><br>

    <label>Foto:</label>
    <input type="file" name="foto"><br>
    <?php if (!empty($user['foto'])): ?>
      <img src="<?= $user['foto'] ?>" width="100"><br>
    <?php endif; ?>
    <br>

    <button type="submit">Update</button>
  </form>
</body>
</html>
