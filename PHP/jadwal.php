<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>E-sapras BBPMP Jabar -Jadwal Ruangan</title>
  <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    h2 {
      color: #0078b7;
    }

    ul {
      list-style-type: none;
      padding: 0;
    }

    li {
      background: #f2f2f2;
      margin-bottom: 10px;
      padding: 15px;
      border-radius: 5px;
    }
    a{
      color: inherit;       
      text-decoration: none;
    }
    .btn_kembali{
      background-color:#007bff;
      color:white;
      width: 120px;
      height:35px;
      text-align:center;
      border-radius:50px;
      font-weight: bold;
      font-size:15px;
    }
    .btn_kembali:hover {
      background-color: #04479fff; 
    }
    .text_kembali{
      top:7px;
      position: relative;
      left:-3px;
    }

  </style>
</head>

<body>
  <?php
  if (isset($_GET['jenis'])) {
    include 'koneksi.php';
    $jenis = $_GET['jenis'];
    $stmt = $koneksi->prepare("SELECT NamaKegiatan, TanggalAwal, TanggalAkhir, WaktuAwal, WaktuAkhir, Nama, Pengusul FROM reservasi WHERE Ruangan = ?");
    $stmt->bind_param("s", $jenis);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Jadwal untuk Ruangan: " . htmlspecialchars($jenis) . "</h2>";

    if ($result->num_rows > 0) {
      echo "<ul>";
      while ($row = $result->fetch_assoc()) {
        echo "<li><strong>" . htmlspecialchars($row['NamaKegiatan']) . "</strong><br>
                  📅 " . htmlspecialchars($row['TanggalAwal']) . " s/d " . htmlspecialchars($row['TanggalAkhir']) . "<br>
                  ⏰ " . htmlspecialchars($row['WaktuAwal']) . " - " . htmlspecialchars($row['WaktuAkhir']) . "<br>
                  👤 Oleh: " . htmlspecialchars($row['Nama']) . " (" . htmlspecialchars($row['Pengusul']) . ")</li>";
      }
      echo "</ul>";
    } else {
      echo "<p>Tersedia, belum ada yang meminjam</p>";
    }

    $stmt->close();
    $koneksi->close();
  } else {
    echo "<p>Jenis ruangan tidak ditentukan.</p>";
  }
  ?>
  <div class="btn_kembali">
    <div class="btn_kembali">
  <a href="#" onclick="history.back(); return false;" class="text_kembali">⭠ Kembali</a>
</div>

</body>

</html>