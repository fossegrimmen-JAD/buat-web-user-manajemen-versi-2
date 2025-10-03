<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin/User</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fa fa-user-circle fa-3x" style="color:#007bff;"></i>
            <h1>Login Admin/User</h1>
            <p>Silakan login untuk masuk ke sistem</p>
        </div>
        <form action="login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label for="nik">NIK</label>
            <input type="text" id="nik" name="nik" required>

            <div class="button-group">
                <button type="submit" class="btn-login">Login</button>
                <a href="register2.php" class="btn-register">Register</a>
            </div>
        </form>
    </div>
</body>
</html>
