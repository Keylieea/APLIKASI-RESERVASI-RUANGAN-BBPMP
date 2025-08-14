<!DOCTYPE html>
<html>

<head>
  <title>E-sapras BBPMP Jabar - Beranda</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
</head>
<style>
  body {
    overflow-x: hidden;
  }

  .qnajudul {
    position: relative;
    left: 40px;
    margin-bottom: 10px;
  }

  .slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    border-radius: 5px;

  }

  .slide.active {
    opacity: 1;
    z-index: 1;
  }

  .custom-gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 40px 60px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .item {
    background-color: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    position: relative;
    height: 250px;
  }

  .item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .item h4 {
    position: absolute;
    bottom: 15px;
    left: 15px;
    font-size: 16px;
    color: #333;
    background-color: rgba(255, 255, 255, 0.7);
    padding: 5px 10px;
    border-radius: 4px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .item1 {
    grid-column: 1 / span 2;
  }

  .item2 {
    grid-column: 3 / span 1;
  }

  .item3 {
    grid-column: 1 / span 1;
  }

  .item4 {
    grid-column: 2 / span 2;
  }

  .hover-text {
    position: absolute;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    width: 100%;
    padding: 10px;
    text-align: center;
    opacity: 0;
    transition: opacity 0.3s ease, transform 0.3s ease;
    transform: translateY(20px);
    font-weight: bold;
  }

  .item:hover .hover-text {
    opacity: 1;
    transform: translateY(0);
  }

  .qna-reservasi-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    padding: 40px 60px;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
  }

  .qna-section,
  .reservasi-section {
    flex: 1 1 500px;
  }

  .qnajudul {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
  }

  .qna-section {
    flex: 1 1 60%;
    min-width: 300px;
  }

  .reservasi-section {
    flex: 1 1 35%;
    min-width: 280px;
    background: #f9f9f9;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    margin-top: 40px;
  }

  .reservasi-box ol {
    padding-left: 20px;
    font-size: 15px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
  }

  .reservasi-box li {
    margin-bottom: 10px;
  }

  .qna-wrapper {
    display: flex;
    flex-direction: column;
    max-width: 700px;
    margin: auto;
    position: relative;
  }

  .qna-column {
    width: 100%;
  }


  .qna-item {
    border-bottom: 1px solid #ccc;
  }

  .qna-question {
    cursor: pointer;
    padding: 15px 10px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .qna-answer {
    padding: 0 10px 15px 10px;
    display: none;
    color: #333;
  }

  .arrow {
    transition: transform 0.3s ease;
  }

  .qna-question.active .arrow {
    transform: rotate(180deg);
  }

  .qna-answer.show {
    display: block;
  }
</style>

<body>
  <?php include 'headeruser.php'; ?>
  <main>
    <div class="header-container">
      <div class="slideshow">
        <img src="../ASSET/BBPMP.jpg" class="slide active">
        <img src="../ASSET/tenis.jpg" class="slide">
        <img src="../ASSET/Aula.jpg" class="slide">
        <img src="../ASSET/tamanBBPMP.jpg" class="slide">
        <img src="../ASSET/mess dan asrama.jpg" class="slide">
      </div>
    </div>

    <h2 style="text-align: center; margin-top: 40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
      Galeri Ruangan di BBPMP
    </h2>

    <div class="custom-gallery">
      <div class="item item1">
        <img src="../ASSET/Aula.jpg" alt="">
        <div class="hover-text">Aula Tangkuban Parahu</div>
      </div>
      <div class="item item2">
        <img src="../ASSET/kelas.jpeg" alt="">
        <div class="hover-text">Kelas Cikurai I</div>
      </div>
      <div class="item item3">
        <img src="../ASSET/kelas.jpeg" alt="">
        <div class="hover-text">Kelas Cikurai II</div>
      </div>
      <div class="item item4">
        <img src="../ASSET/mess dan asrama.jpg" alt="">
        <div class="hover-text">Mess 1</div>
      </div>
    </div>
  </main>
  <br>
  <br>
  <br>
  <br>
  <div class="qna-reservasi-container">
    <div class="qna-section">
      <h2 class="qnajudul">Yang perlu anda ketahui</h2>
      <div class="qna-wrapper">
        <div class="qna-column">

          <div class="qna-item">
            <div class="qna-question" onclick="toggleQnA(this)">
              Apa saja jenis ruangan yang tersedia untuk disewa di BBPMP Jabar?<span class="arrow">⌄</span>
            </div>
            <div class="qna-answer">Ruangan yang tersedia meliputi Aula Tangkuban Parahu untuk kegiatan besar,
              Kelas Cikurai I dan II untuk pelatihan atau kelas kecil-menengah,
              serta Mess dan Asrama untuk kebutuhan penginapan peserta kegiatan.
            </div>
          </div>

          <div class="qna-item">
            <div class="qna-question" onclick="toggleQnA(this)">
              Bagaimana prosedur pengecekan ketersediaan ruangan sebelum reservasi?<span class="arrow">⌄</span>
            </div>
            <div class="qna-answer">Pengguna dapat mengecek ketersediaan ruangan dengan menghubungi bagian layanan umum
              BBPMP Jawa Barat melalui
              telepon, email, atau mengakses jadwal penggunaan ruangan (jika tersedia online).
              Setelah itu, konfirmasi reservasi bisa dilakukan jika ruangan masih tersedia.
            </div>
          </div>
          <div class="qna-item">
            <div class="qna-question" onclick="toggleQnA(this)">
              Berapa lama durasi maksimal penggunaan ruangan dalam satu hari?<span class="arrow">⌄</span>
            </div>
            <div class="qna-answer"> Secara umum, kedua kelas memiliki fasilitas yang serupa, seperti proyektor, papan
              tulis, dan kursi-meja
              belajar. Namun,
              perbedaan kecil bisa terletak pada tata letak atau kapasitas ruangan, tergantung kebutuhan pengguna.
            </div>
          </div>

          <div class="qna-item">
            <div class="qna-question" onclick="toggleQnA(this)">
              Apakah ruangan di BBPMP Jawa Barat bisa digunakan pada akhir pekan atau hari libur?<span
                class="arrow">⌄</span>
            </div>
            <div class="qna-answer"> Durasi penggunaan ruangan umumnya dibatasi hingga pukul 17.00 WIB. Namun, untuk
              kegiatan khusus yang
              membutuhkan waktu lebih panjang,
              pengguna dapat mengajukan izin khusus kepada pengelola BBPMP.
            </div>
          </div>

          <div class="qna-item">
            <div class="qna-question" onclick="toggleQnA(this)">
              Apakah ada perbedaan fasilitas antara Kelas Cikurai I dan Cikurai II? <span class="arrow">⌄</span>
            </div>
            <div class="qna-answer">Ya, penggunaan ruangan pada akhir pekan atau hari libur dimungkinkan, namun harus
              diajukan terlebih dahulu dan
              mendapat persetujuan dari pihak pengelola BBPMP.
              Ketersediaan dan petugas operasional akan disesuaikan dengan jadwal kegiatan yang direncanakan.
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="reservasi-section">
      <h2 class="qnajudul">Cara reservasi</h2>
      <div class="reservasi-box">
        <ol>
          <li>Login ke akun Anda terlebih dahulu.</li>
          <li>Pilih jenis ruangan yang ingin dipesan.</li>
          <li>Klik pada gambar/kartu ruangan untuk melihat jadwal.</li>
          <li>Tentukan tanggal dan waktu yang diinginkan.</li>
          <li>Klik tombol “Pesan” dan isi formulir reservasi.</li>
          <li>Tunggu konfirmasi dari admin. <br> (Maksimal menunggu jawaban 3 hari kerja)</li>
        </ol>
      </div>
    </div>
  </div>
  <script>
    function toggleQnA(el) {
      const currentlyActive = document.querySelector('.qna-question.active');
      const answerShown = el.nextElementSibling;

      if (currentlyActive && currentlyActive !== el) {
        currentlyActive.classList.remove('active');
        currentlyActive.nextElementSibling.classList.remove('show');
      }

      el.classList.toggle('active');
      answerShown.classList.toggle('show');
    }
    let slideIndex = 0;
    const slides = document.querySelectorAll('.header-container .slide');

    function showSlides() {
      slides.forEach((slide, i) => {
        slide.classList.remove('active');
      });

      slideIndex = (slideIndex + 1) % slides.length;
      slides[slideIndex].classList.add('active');
    }

    slides[slideIndex].classList.add('active');

    setInterval(showSlides, 4000);
  </script>
  <br>
  <br>
  <br>
  <footer>
    <div class="foottxt">
      <p class="txtbawah1">© 2025 E-Sapras BBPMP Jawa Barat</p>
      <p class="txtbawah2">Jl. Raya Batujajar No.KM.2 No.90 | Telp: (022) 686 6152</p>
      <p class="txtbawah2">saprasbbpmpjbr@gmail.com</p>
    </div>
  </footer>
</body>

</html>