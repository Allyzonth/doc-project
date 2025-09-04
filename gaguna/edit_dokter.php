<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Edit Data Konsultasi</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="Assets/EditData.css">
  <link rel="website icon" type="png" href="Assets/adminlogoo.png">
</head>
<body>
  <nav>
    <div class="navbar">
      <img src="Assets/dokter.png" alt="Logo" />
    </div>
    <header>Admin - Dokter Online</header>
    <ul>
      <li>
        <a href="datadokter.php">Back</a>
      </li>
      <li>
        <a href="datadokter.php">Dokter</a>
      </li>
    </ul>
  </nav>
  <main>
    <div class="container">
      <h2>Edit Data konsultasi</h2>
      <?php
      // Koneksi ke database
      $host = "localhost";
      $username = "root";
      $password = "";
      $database = "pemweb";

      $conn = mysqli_connect($host, $username, $password, $database);

      // Cek koneksi
      if (!$conn) {
        die("Koneksi database gagal: " . mysqli_connect_error());
      }

      if (isset($_GET['nama'])) {
        $nama = $_GET['nama'];

        // Query untuk mendapatkan data konsultasi berdasarkan nama
        $sql = "SELECT * FROM dokter WHERE nama_dokter = '$nama'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
          $row = mysqli_fetch_assoc($result);
          ?>
          <form action="data_editdok.php" method="POST">
            <label for="nama_dokter">Nama dokter:</label>
            <input type="text" id="nama_dokter" name="nama_dokter" value="<?php echo $row['nama_dokter']; ?>" required>
            <label for="kode_dokter">Kode Dokter:</label>
            <input type="text" id="kode_dokter" name="kode_dokter" value="<?php echo $row['kode_dokter']; ?>" required>
            <label for="spesialis">Spesialis:</label>
            <input type="text" id="spesialis" name="spesialis" value="<?php echo $row['spesialis']; ?>" required>
            <label for="jadwal_konsul">Jadwal Konsultasi:</label>
            <input id="jadwal_konsul" name="jadwal_konsul" value="<?php echo $row['jadwal_konsul']; ?>" required>
            <label for="harga">Harga:</label>
            <input type="text" id="harga" name="harga" value="<?php echo $row['harga']; ?>" required>
            <input type="file" id="gambar" name="gambar">
            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['gambar']); ?>" alt="Gambar Dokter" width="100">
            <button type="submit">Simpan</button>
          </form>
          <?php
        } else {
          echo "<p>Data tidak ditemukan</p>";
        }
      } else {
        echo "<p>ID tidak ditemukan</p>";
      }

      // Tutup koneksi
      mysqli_close($conn);
      ?>
    </div>
  </main>
  <footer>
    <div class="scroll-to-top" onclick="scrollToTop()"><i class="fas fa-arrow-up"></i></div>
    <p>Hak Cipta &copy; 2023 Profil Kesehatan</p>
  </footer>
  <script src="Script.js"></script>
</body>
</html>
