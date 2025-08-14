<?php
include 'koneksi.php';
session_start();

if ($_SESSION['role'] !== 'admin') {
  echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>";
  exit;
}

if (!isset($_GET['id'])) {
  echo "<script>alert('ID tidak ditemukan'); window.location='atminberanda.php';</script>";
  exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM reservasi WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "<script>alert('Data tidak ditemukan'); window.location='atminberanda.php';</script>";
  exit;
}

if (isset($_POST['submit'])) {
  $Nama = $_POST['Nama'];
  $NoHP = $_POST['NoHP'];
  $Email = $_POST['Email'];
  $NamaKegiatan = $_POST['NamaKegiatan'];
  $Pengusul = $_POST['Pengusul'];
  $Namainstansi = $_POST['Namainstansi'];
  $Alamat = $_POST['Alamat'];
  $TanggalAwal = $_POST['TanggalAwal'];
  $TanggalAkhir = $_POST['TanggalAkhir'];
  $WaktuAwal = $_POST['WaktuAwal'];
  $WaktuAkhir = $_POST['WaktuAkhir'];
  $JenisUsulan = $_POST['JenisUsulan'];

  $update = mysqli_query($koneksi, "UPDATE reservasi SET 
        Nama='$Nama',
        NoHP='$NoHP',
        Email='$Email',
        NamaKegiatan='$NamaKegiatan',
        Pengusul='$Pengusul',
        Namainstansi='$Namainstansi',
        Alamat='$Alamat',
        TanggalAwal='$TanggalAwal',
        TanggalAkhir='$TanggalAkhir',
        WaktuAwal='$WaktuAwal',
        WaktuAkhir='$WaktuAkhir',
        JenisUsulan='$JenisUsulan'
        WHERE id='$id'");

  if ($update) {
    echo "<script>alert('Data berhasil diperbarui'); window.location='atminberanda.php';</script>";
  } else {
    echo "<script>alert('Gagal memperbarui data');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Data</title>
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

    .btn {
      background-color: #007bff;
      padding: 10px 25px;
      font-weight: bold;
      color: white;
      border: none;
      border-radius: 25px;
      font-size: 15px;
      cursor: pointer;
      display: block;
      margin: 0 auto;
      width: 200px;
    }

    .garis,
    .garis2 {
      font-size: 20px;
      font-weight: bold;
      color: #8a8989;
      margin: 0 10px;
    }
  </style>
</head>

<body>

  <div class="container">
    <h2>Edit Data Peminjaman Fasilitas</h2>
    <form method="post">
      <div class="form-row">
        <div class="column">
          <label>Nama</label>
          <input type="text" name="Nama" value="<?php echo $data['Nama']; ?>" required>

          <label>No HP</label>
          <input type="text" name="NoHP" value="<?php echo $data['NoHP']; ?>" required>

          <label>Email</label>
          <input type="email" name="Email" value="<?php echo $data['Email']; ?>" required>

          <label>Nama Kegiatan</label>
          <input type="text" name="NamaKegiatan" value="<?php echo $data['NamaKegiatan']; ?>" required>

          <label>Pengusul</label>
          <select name="Pengusul" required>
            <option value="">Pilih Pengusul</option>
            <option value="Pribadi" <?= $data['Pengusul'] == 'Pribadi' ? 'selected' : '' ?>>Pribadi</option>
            <option value="Instansi" <?= $data['Pengusul'] == 'Instansi' ? 'selected' : '' ?>>Instansi</option>
            <option value="Organisasi" <?= $data['Pengusul'] == 'Organisasi' ? 'selected' : '' ?>>Organisasi</option>
            <option value="Tim Kerja (Internal BBPMP)" <?= $data['Pengusul'] == 'Tim Kerja (Internal BBPMP)' ? 'selected' : '' ?>>Tim Kerja (Internal BBPMP)</option>
            <option value="Dukman / Bag. Umum (Internal BBPMP)" <?= $data['Pengusul'] == 'Dukman / Bag. Umum (Internal BBPMP)' ? 'selected' : '' ?>>Dukman / Bag. Umum (Internal BBPMP)</option>
          </select>

          <label>Nama Instansi / Timker / Lainnya</label>
          <input type="text" name="Namainstansi" value="<?php echo $data['Namainstansi']; ?>">

          <label>Alamat</label>
          <textarea name="Alamat" rows="3"><?php echo $data['Alamat']; ?></textarea>
        </div>

        <div class="column">
          <label>Tanggal Kegiatan</label>
          <div style="display: flex; align-items: center;">
            <input type="date" name="TanggalAwal" value="<?php echo $data['TanggalAwal']; ?>" required>
            <span class="garis">-</span>
            <input type="date" name="TanggalAkhir" value="<?php echo $data['TanggalAkhir']; ?>" required>
          </div>

          <label>Waktu Kegiatan</label>
          <div style="display: flex; align-items: center;">
            <input type="time" name="WaktuAwal" value="<?php echo $data['WaktuAwal']; ?>" required>
            <span class="garis2">-</span>
            <input type="time" name="WaktuAkhir" value="<?php echo $data['WaktuAkhir']; ?>" required>
          </div>

          <label>Jenis Usulan</label>
          <select name="JenisUsulan" required>
            <option value="">Pilih Jenis Usulan</option>
            <option value="internal" <?= $data['JenisUsulan'] == 'internal' ? 'selected' : '' ?>>Internal</option>
            <option value="eksternal/umum" <?= $data['JenisUsulan'] == 'eksternal/umum' ? 'selected' : '' ?>>Eksternal /
              Umum</option>
          </select>
        </div>
      </div>

      <button type="submit" name="submit" class="btn">Simpan Perubahan</button>
    </form>
  </div>

</body>

</html>