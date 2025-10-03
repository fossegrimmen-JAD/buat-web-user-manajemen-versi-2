<?php
include 'koneksi.php';

// Ambil semua data dari tabel pengguna
$sql = "SELECT * FROM pengguna ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Pengguna</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    th {
      background: black;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
    }
    .btn {
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      transition: background 0.2s, transform 0.2s;
      margin-left: 2px;
    }
    .btn-register {
      background: linear-gradient(90deg, #e74a3b 60%, #ff7675 100%);
      color: #fff;
    }
    .btn-register:hover {
      background: linear-gradient(90deg, #ff7675 0%, #e74a3b 100%);
      transform: translateY(-2px) scale(1.05);
    }
    .btn-logout {
      background: linear-gradient(90deg, #d63031 60%, #636e72 100%);
      color: #fff;
    }
    .btn-logout:hover {
      background: linear-gradient(90deg, #636e72 0%, #d63031 100%);
      transform: translateY(-2px) scale(1.05);
    }
  </style>
</head>
<body>

  <div style="display:flex;justify-content:flex-end;align-items:center;width:90%;margin:auto 0 20px auto;gap:10px;">
    <a href="register2.php" class="btn btn-logout" style="background:#d63031;color:#fff;padding:8px 16px;border-radius:5px;text-decoration:none;font-weight:bold;">Logout</a>
  </div>

  <h2>Daftar Pengguna</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>NIK</th>
      <th>Username</th>
      <th>Foto</th>
      <th>Waktu Dibuat</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['nik']) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td>
            <?php if (!empty($row['foto'])): ?>
              <img src="<?= htmlspecialchars($row['foto']) ?>" alt="Foto">
            <?php else: ?>
              (Tidak ada foto)
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">Belum ada data pengguna.</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
