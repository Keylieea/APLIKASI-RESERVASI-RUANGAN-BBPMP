<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
  <title>Form Kegiatan</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background-color: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      height: 700px;
    }

    .form-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .column {
      flex: 1;
      min-width: 300px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-family: serif;
      color: #333;
      font-weight: 500;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    textarea {
      resize: vertical;
    }

    .header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .header img {
      width: 50px;
      height: auto;
    }

    .header-text {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .header-text1 {
      font-size: 18px;
      margin-top: 25px;
      position: relative;
      left: -270px;
    }

    .header-text2 {
      font-size: 20px;
      color: rgb(4, 4, 255);
      position: relative;
      left: -275px;
      margin-top: 25px;
    }

    .btn {
      background-color: #007bff;
      padding: 10px 24px;
      font-weight: bold;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 15px;
      cursor: pointer;
      display: block;
      margin: 20px auto 0 auto;
      width: 200px;
      left: 205px;
      bottom:230px;
      position: relative;
    }

    .keterangan_reservasi {
      position: relative;
      color: red;
      font-size: 11px;
      text-align: center;
      left: 330px;
      bottom: 228px
    }

    .inline-group {
      display: flex;
      gap: 10px;
    }

    .inline-group span {
      align-self: center;
      font-size: 20px;
      font-weight: bold;
      color: #888;
    }
    .btn_batal{
      background-color: #d3d3d3;
      padding: 10px 25px;
      font-weight: bold;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 15px;
      cursor: pointer;
      display: block;
      margin: 20px auto 0 auto;
      width: 90px;
      left: 54px;
      bottom:287px;
      position: relative;
    }
    a{
      text-decoration:none;
      color:white;
    }
  </style>
</head>

<?php 
session_start();
if (!isset($_SESSION['id'])) {
  echo "<script>alert('Silakan login terlebih dahulu');window.location='../HTML/formlogin.html'</script>";
  exit;
}
?>

<body>

  <div class="container">
    <div class="header">
      <img src="../ASSET/homelogo.png" alt="Logo">
      <div class="header-text">Formulir Peminjaman Fasilitas </div>
      <div class="header-text1">BBPMP</div>
      <div class="header-text2">Jabar</div>
    </div>

    <?php
    $ruangan = $_GET['ruangan'] ?? '';
    ?>
    <form action="proses_reservasi.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="Ruangan" value="<?php echo htmlspecialchars($ruangan); ?>">
      <div class="form-row">
        <div class="column">
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" required>

          <label for="NoHP">No. HP</label>
          <input type="text" id="NoHP" name="NoHP" required>

          <label for="Email">Email</label>
          <input type="email" id="Email" name="Email" required>

          <label for="NamaKegiatan">Nama Kegiatan</label>
          <input type="text" id="NamaKegiatan" name="NamaKegiatan" required>

          <label for="Pengusul">Pengusul</label>
          <select id="Pengusul" name="Pengusul" required>
            <option value="">Pilih Pengusul</option>
            <option value="Pribadi">Pribadi</option>
            <option value="Instansi">Instansi</option>
            <option value="Organisasi">Organisasi</option>
            <option value="Tim Kerja (Internal BBPMP)">Tim Kerja (Internal BBPMP)</option>
            <option value="Dukman / Bag. Umum (Internal BBPMP)">Dukman / Bag. Umum (Internal BBPMP)</option>
          </select>

          <label for="Namainstansi">Nama Instansi / Timker / Lainnya</label>
          <input type="text" id="Namainstansi" name="Namainstansi">

          <label>(Lampirkan surat resmi jika Instansi):</label>
          <input type="file" name="lampiran" accept=".jpg,.jpeg,.png,.pdf">
          <p class="keterangan_reservasi">* Maksimal menunggu jawaban 3 hari kerja</p>
        </div>
        <div class="column">
          <label for="TanggalAwal">Tanggal Kegiatan</label>
          <div class="inline-group">
            <input type="date" id="TanggalAwal" name="TanggalAwal" required>
            <span>-</span>
            <input type="date" id="TanggalAkhir" name="TanggalAkhir" required>
          </div>

          <label for="WaktuAwal">Waktu Kegiatan</label>
          <div class="inline-group">
            <input type="time" id="WaktuAwal" name="WaktuAwal" required>
            <span>-</span>
            <input type="time" id="WaktuAkhir" name="WaktuAkhir" required>
          </div>

          <label for="JenisUsulan">Jenis Usulan</label>
          <select id="JenisUsulan" name="JenisUsulan" required>
            <option value="">Pilih Jenis Usulan</option>
            <option value="internal">Internal</option>
            <option value="eksternal/umum">Eksternal / Umum</option>
          </select>

          <label for="Alamat">Alamat</label>
          <textarea id="Alamat" name="Alamat" rows="3"></textarea>
        </div>
      </div>

      <button type="submit" class="btn">Pesan</button>
      <div class="btn_batal">
        <a href="#" onclick="history.back(); return konfirmasiHapus();">Batal</a>
      </div>
    </form>
    <script>
    function konfirmasiHapus() {
      return confirm("Apakah yakin Anda ingin membatalkan?");
    }
  </script>
</body>

</html>
