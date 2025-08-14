<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Informasi Fasilitas BBPMP Jabar</title>
    <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
    <style>
        body {
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .bg1 {
            background: #ffffff;
            width: 100%;
            margin-top: 10px;
        }

        .bg2 {
            background: #0090d4;
            position: relative;
            left: 63px;
            width: 90%;
            height: 160px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            border-radius: 5px;
            align-items: center;
        }

        .textj1 {
            font-size: 35px;
            margin-left: 20px;
        }

        .textj2 {
            margin-left: 20px;
            margin-top: 5px;
        }

        .group1 {
            text-align: center;
            margin-top: 20px;
            right: 400px;
            position: relative;
        }

        .group1 a {
            margin: 0 10px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            border-bottom: 2px solid transparent;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.3s ease;
            background: #f3f3f3ff;
        }

        .group1 a:hover,
        .group1 a.active {
            background-color: #007bff;
            color: white;
        }

        .card-wrapper {
            background: #ffffff;
            width: 90%;
            margin: 30px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: #ffffff;
            width: 350px;
            height: 370px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            border-radius: 5px;
            cursor: pointer;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 6px 6px 20px rgba(0, 0, 0, 0.3);
        }

        .card.hide {
            opacity: 0;
            transform: scale(0.95);
            pointer-events: none;
            position: absolute;
        }

        .card img {
            width: 100%;
            height: 200px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            object-fit: cover;
        }

        .card-content {
            padding: 10px;
        }

        .category {
            font-size: 15px;
            color: blue;
        }

        .title {
            font-size: 25px;
            font-weight: bold;
            color: black;
            margin: 10px 0 5px;
        }

        .desc {
            font-size: 15px;
            color: black;
            margin: 5px 0;
        }

        .status {
            font-weight: bold;
            margin-top: 10px;
            padding: 5px 10px;
            display: inline-block;
            border-radius: 5px;
        }

        .status-kosong {
            color: #28a745;
            background-color: #d4edda;
        }

        .status-pinjam {
            color: #dc3545;
            background-color: #f8d7da;
        }
    </style>
</head>

<body>
    <?php include '../PHP/headeruser.php'; ?>
    <main>
        <div class="bg1">
            <div class="bg2">
                <h2 class="textj1">Informasi Fasilitas BBPMP Jabar</h2>
                <p class="textj2">Daftar ruangan dan kapasitas yang tersedia</p>
            </div>

            <div class="group1">
                <a class="active" onclick="filterKategori(this, 'semua')">Semua</a>
                <a onclick="filterKategori(this, 'aula')">Aula</a>
                <a onclick="filterKategori(this, 'kelas')">Kelas</a>
                <a onclick="filterKategori(this, 'mess')">Mess</a>
            </div>

            <div class="card-wrapper">
                <div class="card-container">
                    <?php
          include '../PHP/koneksi.php';
          $query = "SELECT * FROM ruangan ORDER BY id_ruangan ASC";
          $result = mysqli_query($koneksi, $query);

          $today = date('Y-m-d');

          while ($row = mysqli_fetch_assoc($result)) {
            $id_ruangan = $row['id_ruangan'];
            $nama = htmlspecialchars($row['nama_ruangan']);
            $deskripsi = nl2br(htmlspecialchars($row['deskripsi']));
            $foto = htmlspecialchars($row['photo']);
            $url = "jadwal.php?jenis=" . urlencode($nama);

            $kategori = '';
            if (stripos($nama, 'aula') !== false) {
              $kategori = 'aula';
            } elseif (stripos($nama, 'kelas') !== false) {
              $kategori = 'kelas';
            } elseif (stripos($nama, 'mess') !== false) {
              $kategori = 'mess';
            } else {
              $kategori = 'lainnya';
            }

            $cek = mysqli_query($koneksi, "
  SELECT Status FROM reservasi
  WHERE Ruangan = '$nama'
  AND '$today' BETWEEN TanggalAwal AND TanggalAkhir
  ORDER BY id DESC LIMIT 1
");


            $statusText = 'Kosong';
            $statusClass = 'status-kosong';

            if (mysqli_num_rows($cek) > 0) {
              $statusRow = mysqli_fetch_assoc($cek);
              $status = strtolower($statusRow['Status']);

              switch ($status) {
                case 'disetujui':
                  $statusText = 'Sudah Dipinjam';
                  $statusClass = 'status-pinjam';
                  break;
                case 'proses':
                  $statusText = 'Sedang Diproses';
                  $statusClass = 'status-pinjam';
                  break;
                case 'pending':
                  $statusText = 'Menunggu Verifikasi';
                  $statusClass = 'status-pinjam';
                  break;
                case 'ditolak':
                  $statusText = 'Ditolak';
                  $statusClass = 'status-pinjam';
                  break;
              }
            }

            echo "
  <div class='card' data-kategori='$kategori' onclick=\"window.location.href='../PHP/$url'\">
    <img src='../ASSET/GALERIDB/$foto' alt='$nama'>
    <div class='card-content'>
      <p class='category'>Ruangan</p>
      <p class='title'>$nama</p>
      <p class='desc'>$deskripsi</p>
      <p class='status $statusClass'>$statusText</p>
    </div>
  </div>
  ";
          }
          ?>
    </main>

    <script>
        function filterKategori(element, kategori) {
            document.querySelectorAll('.group1 a').forEach(a => a.classList.remove('active'));
            element.classList.add('active');

            const cards = document.querySelectorAll('.card');

            cards.forEach(card => {
                const cardKategori = card.getAttribute('data-kategori');
                if (kategori === 'semua' || cardKategori === kategori) {
                    card.classList.remove('hide');
                } else {
                    card.classList.add('hide');
                }
            });
        }
    </script>
</body>

</html>