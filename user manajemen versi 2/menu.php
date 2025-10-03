<?php
include 'koneksi.php';

$sql = "SELECT * FROM manajemen";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Manajemen User</title>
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
      background: #0098B0;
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
      padding: 5px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-edit {
      background: #1cc88a;
      color: white;
    }
    .btn-delete {
      background: #e74a3b;
      color: white;
    }
  </style>
</head>
<body>

  <div style="display:flex;justify-content:flex-end;align-items:center;width:90%;margin:auto 0 20px auto;gap:10px;">
    <a href="register2.php" class="btn btn-register" style="background:#e74a3b;color:#fff;padding:8px 16px;border-radius:5px;text-decoration:none;font-weight:bold;">Logout</a>
  </div>

  <h2>Daftar Manajemen User</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>NIK</th>
      <th>Email</th>
      <th>Foto</th>
      <th>Perusahaan</th>
      <th>Waktu Di Buat</th>
      <th>Aksi</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['nik'] ?></td>
          <td><?= $row['email'] ?></td>
          <td>
            <?php if (!empty($row['foto'])): ?>
              <img src="<?= $row['foto'] ?>" alt="Foto">
            <?php else: ?>
              (Tidak ada foto)
            <?php endif; ?>
          </td>
          <td><?= $row['perusahaan'] ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                <form action="delete.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin mau hapus?')">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-delete">Hapus</button>
                </form>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="7">Belum ada data manajemen.</td></tr>
    <?php endif; ?>

  </table>

</body>
</html>
