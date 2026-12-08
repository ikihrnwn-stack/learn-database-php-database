<html>
  <head>
    <title>Buku Tamu</title>
  </head>
  <body>
    <form method="post" action="simpan.php">
      <label>Nama:</label> <br />
      <input type="text" name="nama" required /><br /><br />
      <label>Pesan:</label> <br />
      <textarea name="pesan" required></textarea><br /><br />
      <button type="Submit">Kirim Data</button>
    </form>
    <?Php
    include "koneksi.php";
    $sql = "select * from bukutamu order by id desc";
    $data = mysqli_query($koneksi, $sql);
    echo "<h3>Data Buku Tamu</h3>";
    while($row = mysqli_fetch_array($data))
      {
        echo "<p>" . htmlspecialchars($row['nama']) . ":" . htmlspecialchars($row['pesan']) . "</p>";
      }
    ?>
  </body>
</html>
