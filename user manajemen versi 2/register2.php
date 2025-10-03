<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>
   
  <form action="register.php" method="post">
     <h1>Register Admin</h1>
    <label>NIK :</label>
    <input type="text" name="nik" maxlength="16" required><br><br>

    <label>Username :</label>
    <input type="text" name="username" required><br><br>

    <label>Password :</label>
    <input type="password" name="password" required><br><br>

    <div class="button-group">
    <button type="submit">Daftar Sebagai Admin</button>
    </div>
    <a href="daftar_user.php" class="user-register-btn" style="margin:24px auto 0 auto;display:block;width:70%;background:#ff9800;color:#fff;border:none;padding:12px 0;border-radius:8px;font-size:16px;cursor:pointer;text-align:center;text-decoration:none;">Daftar sebagai User</a>
    <a href="menu.php" class="btn-login-admin" style="display:block;margin:18px auto 0 auto;width:70%;background:#007bff;color:#fff;border:none;padding:12px 0;border-radius:8px;font-size:16px;cursor:pointer;text-align:center;text-decoration:none;font-weight:bold;">Login Admin</a>
  </form>
</body>
</html>
