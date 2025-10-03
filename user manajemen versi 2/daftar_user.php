<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik      = $_POST['nik'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // handle upload foto
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // buat folder kalau belum ada
        }
        $fotoName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fotoName;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $targetFile; // simpan path ke DB
        }
    }

    $sql = "INSERT INTO pengguna (nik, username, password, foto) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nik, $username, $password, $foto);

    if ($stmt->execute()) {
         header("Location: user_login.php");
        exit();
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
    <link rel="stylesheet" href="daftar_user.css">
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <h1>Daftar</h1>
        <label>NIK</label><br>
        <input type="text" name="nik" maxlength="16" required><br><br>

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Foto</label><br>
        <input type="file" name="foto" accept="image/*" required><br><br>

        <button type="submit">Daftar</button>
        <a href="user_login.php" class="btn-login-user" style="display:block;margin:18px auto 0 auto;width:70%;background:#007bff;color:#fff;border:none;padding:12px 0;border-radius:8px;font-size:16px;cursor:pointer;text-align:center;text-decoration:none;font-weight:bold;">Login User</a>
    </form>
</body>
</html>
