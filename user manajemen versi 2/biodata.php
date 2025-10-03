<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biodata</title>
  <link rel="stylesheet" href="biodata.css">
</head>
<body>

  <div class="container">
    <h2>BIODATA MANAJEMEN USER</h2>

    <!-- Form Input -->
    <form action="simpan_manajemen.php" method="post" enctype="multipart/form-data">
      <!-- input nik -->
      <div class="input">
        <label for="nik">NIK:</label>
        <input type="text" name="nik" maxlength="16" required>
      </div>

      <!-- input email -->
      <div class="input">
        <label for="email">Email:</label>
        <input type="email" name="email" required>
      </div>

      <!-- input foto -->
      <div class="input">
        <label for="foto">Foto:</label>
        <input type="file" name="foto" accept="image/*" required>
      </div>

      <!-- input perusahaan -->
      <div class="input">
        <label for="company">Nama Company:</label>
        <input type="text" name="company" required>
      </div>

      <button type="submit" class="btn">Simpan</button>
    </form>
  </div>

</body>
</html>
