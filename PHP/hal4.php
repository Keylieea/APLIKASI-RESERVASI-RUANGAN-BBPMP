<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>E-sapras BBPMP Jabar - Kontak</title>
    <link rel="stylesheet" href="../CSS/style3.css">
    <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
</head>

<body>
    <?php include 'headeruser.php'; ?>
    <main>

        <div class="bg1">
            <div class="bg2" ?>
                <h2 class="textj1">BBPMP Provinsi Jawa Barat Kampus I</h2>
                <text class="textj2">Jl. Raya Batujajar No.KM.2 No.90, Laksanamekar, Kec. Padalarang, Kabupaten Bandung
                    Barat, Jawa Barat 40553</text>
            </div>
            <div class="bg3">
                <div class="bg4">
                    <h2 class="textj3">Tentang Kami</h2>
                    <text class="textj4">Balai Besar Penjaminan Mutu Pendidikan (BBPMP) Provinsi Jawa Barat merupakan
                        unit pelaksana teknis Kementerian
                        <br> Pendidikan Dasar dan Menengah yang berada di dua lokasi Kampus 1 berlokasi di Padalarang
                        Kabupaten Bandung Barat <br>
                        Dan Kampus 2 Berlokasi di Jayagiri Lembang Kabupaten Bandung Barat</text>

                    <h2 class="textj5">Kontak</h2>
                    <span class="textj6">📞 (022) 686 6152</span>
                    <span class="textj7">📱 081 1117 1313</span>
                    <a class="btn3"
                        href="https://api.whatsapp.com/send/?phone=628111171313&text&type=phone_number&app_absent=0">
                        <span class="txtbnt3">Chat WhatsApp</span>
                    </a>

                    </button>
                    <span class="textj8">✉️ saprasbbpmpjbr@gmail.com</span>
                    <span class="textj9">📍 Lihat di Google Maps</span>

                    <div class="map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3429.8658355569937!2d107.49981267430825!3d-6.87763696729425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e49561a2c469%3A0xdbb4904025ba391e!2sBalai%20Besar%20Penjaminan%20Mutu%20Pendidikan%20(BBPMP)%20Jawa%20Barat!5e1!3m2!1sid!2sid!4v1752717620468!5m2!1sid!2sid"
                            width="95%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function toggleProfile() {
                var card = document.getElementById("profileCard");
                card.style.display = (card.style.display === "block") ? "none" : "block";
            }

            window.onclick = function (event) {
                if (!event.target.matches('.profile-btn')) {
                    var card = document.getElementById("profileCard");
                    if (card && card.style.display === "block") {
                        card.style.display = "none";
                    }
                }
            }
        </script>
</body>

</html>