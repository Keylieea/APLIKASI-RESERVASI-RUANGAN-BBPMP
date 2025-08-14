<?php
include 'koneksi.php';
$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM ruangan WHERE id_ruangan = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>
  <title>Edit Ruangan</title>
  <style>
    /* salin CSS dari form yang kamu berikan */
    * {
      box-sizing: border-box;
    }

    body,
    html {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }

    .wrapp_form {
      width: 370px;
      padding: 20px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
      border-radius: 8px;
      background-color: #fff;
    }

    input,
    textarea {
      padding: 7px;
      border: 1px solid #ccc;
      border-radius: 4px;
      transition: border-color 0.3s;
      width: 100%;
      margin-top: 5px;
    }

    input:focus,
    textarea:focus {
      border-color: #007bff;
      outline: none;
    }

    label {
      font-weight: bold;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: #fff;
      border: none;
      margin-top: 10px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }

    .txt_tambah {
      text-align: center;
      position: relative;
      bottom: 9px;
    }

    .text_kembali {
      bottom: 360px;
      position: relative;
      left: 325px;
      text-decoration: none;
      color: black;
    }
  </style>
</head>

<body>
  <div class="wrapp_form">
    <h2 class="txt_tambah">Edit Ruangan</h2>
    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $data['id_ruangan']; ?>">

      <label>Nama Ruangan:</label><br>
      <input type="text" name="nama" value="<?= $data['nama_ruangan']; ?>"><br><br>

      <label>Deskripsi:</label><br>
      <textarea name="deskripsi"><?= $data['deskripsi']; ?></textarea><br><br>

      <label>Ganti Gambar (Opsional):</label><br>
      <input type="file" name="foto"><br><br>

      <input type="submit" value="Simpan">
      <div class="kembali">
        <a href="infomin.php" onclick="return konfirmasiHapus()" class="text_kembali">X</a>
      </div>
    </form>
  </div>

  <script>
    function konfirmasiHapus() {
      return confirm("Apakah yakin Anda ingin membatalkan?");
    }
  </script>
</body>

</html>