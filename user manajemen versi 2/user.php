

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="user.css">
</head>
<body>
    <form action="user_login_konek.php" method="post">
        <h1>Register User</h1>

        <label>NIK</label>
        <input type="text" name="nik" maxlength="16" required><br><br>

        <label>Nama</label>
        <input type="text" name="username" required><br><br>

        <label>Password</label>
        <input type="password" name="password" required><br><br>

    <button type="submit" style="display:block;margin:18px auto 0 auto;width:70%;background:#007bff;color:#fff;border:none;padding:12px 0;border-radius:8px;font-size:16px;cursor:pointer;text-align:center;text-decoration:none;font-weight:bold;">Daftar</button>
    <a href="user_login.php" class="user-login-btn" style="display:block;margin:18px auto 0 auto;width:70%;background:#007bff;color:#fff;border:none;padding:12px 0;border-radius:8px;font-size:16px;cursor:pointer;text-align:center;text-decoration:none;font-weight:bold;">Login User</a>
    </form>
</body>
</html>