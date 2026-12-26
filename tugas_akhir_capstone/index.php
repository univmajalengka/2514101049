<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantai Melasti Bali | Wisata Alam</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f5f7f8;
            color: #263238;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: #fff;
        }

        nav h2 {
            color: #087e8b;
        }

        nav a {
            text-decoration: none;
            color: #263238;
            margin-left: 22px;
            font-weight: bold;
        }

        .hero {
            min-height: 550px;
            background:
                linear-gradient(rgba(0,0,0,.42), rgba(0,0,0,.42)),
                url('images/hero-wisata.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 30px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background: #087e8b;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .content {
            padding: 65px 10%;
            text-align: center;
        }

        .content h2 {
            margin-bottom: 20px;
            color: #087e8b;
        }

        .content p {
            line-height: 1.8;
            max-width: 750px;
            margin: auto;
        }

        .menu {
            margin-top: 25px;
        }

        footer {
            background: #173b45;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media (max-width: 700px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 6px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 34px;
            }
        }


/* Bagian daya tarik wisata */
.daya-tarik {
    padding: 65px 8%;
    text-align: center;
    background: #fff;
}

.daya-tarik h2,
.galeri h2,
.lokasi h2 {
    color: #087e8b;
    margin-bottom: 15px;
}

.kartu-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 30px;
}

.kartu {
    background: #f5f7f8;
    border-radius: 10px;
    padding: 25px;
    line-height: 1.7;
}

.kartu h3 {
    margin-bottom: 10px;
    color: #087e8b;
}

/* Galeri foto */
.galeri {
    padding: 65px 8%;
    text-align: center;
}

.galeri-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-top: 30px;
}

.galeri-container img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px;
}

/* Lokasi */
.lokasi {
    padding: 65px 8%;
    text-align: center;
    background: #fff;
}

.lokasi iframe {
    width: 100%;
    height: 350px;
    border: 0;
    border-radius: 10px;
    margin-top: 25px;
}

@media (max-width: 700px) {
    .kartu-container,
    .galeri-container {
        grid-template-columns: 1fr;
    }
}
     
/* Video Promosi */
.video-promosi {
    padding: 75px 8%;
    text-align: center;
    background: #ffffff;
}

.video-promosi h2 {
    color: #087e8b;
    font-size: 30px;
    margin-bottom: 15px;
}

.video-promosi p {
    color: #607078;
    line-height: 1.8;
    margin-bottom: 30px;
}

.video-container {
    max-width: 850px;
    margin: 0 auto 30px;
    aspect-ratio: 16 / 9;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.video-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

    </style>
</head>

<body>

<nav>
    <h2>Pantai Melasti</h2>

    <div>
        <a href="index.php">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="pemesanan.php">Pemesanan</a>
        <a href="data_pesanan.php">Data Pesanan</a>
    </div>
</nav>

<section class="hero">
    <div>
        <h1>Pesona Pantai Melasti Bali</h1>
        <p>Nikmati keindahan alam, pasir putih, dan laut biru yang memukau.</p>
        <a href="pemesanan.php" class="btn">Pesan Paket Wisata</a>
    </div>
</section>

<section class="content" id="tentang">
    <h2>Selamat Datang di Pantai Melasti</h2>

    <p>
        Pantai Melasti merupakan salah satu destinasi wisata
        unggulan di Bali yang menawarkan pemandangan laut yang
        indah, pasir putih, serta tebing kapur yang memukau.
        Nikmati pengalaman liburan yang menyenangkan bersama
        keluarga maupun teman.
    </p>

    <div class="menu">
        <a href="pemesanan.php" class="btn">Mulai Pemesanan</a>
    </div>
</section>


<section class="daya-tarik">
    <h2>Daya Tarik Pantai Melasti</h2>
    <p>Temukan keindahan dan pengalaman menarik di Pantai Melasti Bali.</p>

    <div class="kartu-container">
        <div class="kartu">
            <h3>Pasir Putih</h3>
            <p>Nikmati keindahan hamparan pasir putih dengan suasana pantai yang menenangkan.</p>
        </div>

        <div class="kartu">
            <h3>Laut Biru</h3>
            <p>Pemandangan air laut yang jernih dan indah menjadi daya tarik tersendiri.</p>
        </div>

        <div class="kartu">
            <h3>Tebing Kapur</h3>
            <p>Tebing kapur yang megah menghadirkan pemandangan alam yang memukau.</p>
        </div>
    </div>
</section>

<section class="galeri">
    <h2>Galeri Pantai Melasti</h2>
    <p>Beberapa keindahan Pantai Melasti dalam dokumentasi foto.</p>

    <div class="galeri-container">
        <img src="images/galeri-1.jpg" alt="Pemandangan Pantai Melasti">
        <img src="images/galeri-2.jpg" alt="Keindahan Laut Pantai Melasti">
        <img src="images/galeri-3.jpg" alt="Tebing Pantai Melasti">
    </div>
</section>

<section class="lokasi">
    <h2>Lokasi Pantai Melasti</h2>
    <p>
        Pantai Melasti terletak di kawasan Ungasan,
        Kecamatan Kuta Selatan, Kabupaten Badung, Bali.
    </p>

    <iframe
        src="https://maps.google.com/maps?q=Pantai%20Melasti%20Bali&t=&z=14&ie=UTF8&iwloc=&output=embed"
        loading="lazy"
        allowfullscreen>
    </iframe>

    <br><br>

    <a
        href="https://www.google.com/maps/search/?api=1&query=Pantai+Melasti+Bali"
        target="_blank"
        class="btn">
        Buka Google Maps
    </a>
</section>

<section class="destinasi">

<!-- VIDEO PROMOSI PANTAI MELASTI -->
<section class="video-promosi">
    <h2>Video Promosi Pantai Melasti</h2>

    <p>
        Saksikan keindahan Pantai Melasti Bali
        melalui video berikut.
    </p>

    <a href="https://youtu.be/M8g3l7AVhtM"
       target="_blank"
       class="thumbnail-video">

        <img
            src="https://img.youtube.com/vi/M8g3l7AVhtM/hqdefault.jpg"
            alt="Video Pantai Melasti Bali">

        <span class="play-button">▶</span>
    </a>
</section>

<section class="paket-wisata" id="paket">
    <h2>Pilihan Paket Wisata Pantai Melasti</h2>

    <p>
        Pilih paket wisata yang sesuai dengan kebutuhan
        dan pengalaman liburan yang kamu inginkan.
    </p>

    <div class="paket-container">

        <div class="paket-card">
            <h3>Reguler</h3>
            <div class="harga">Rp25.000</div>
            <p>
                Paket wisata reguler untuk menikmati
                keindahan Pantai Melasti.
            </p>
            <a href="pemesanan.php">Pesan Sekarang</a>
        </div>

        <div class="paket-card">
            <h3>Premium</h3>
            <div class="harga">Rp75.000</div>
            <p>
                Paket wisata premium dengan fasilitas
                tambahan dan pengalaman lebih istimewa.
            </p>
            <a href="pemesanan.php">Pesan Sekarang</a>
        </div>

        <div class="paket-card">
            <h3>Keluarga</h3>
            <div class="harga">Rp100.000</div>
            <p>
                Paket wisata keluarga untuk 4 orang
                dengan pengalaman liburan bersama.
            </p>
            <a href="pemesanan.php">Pesan Sekarang</a>
        </div>

    </div>
</section>

</section>

<footer>
    <p>&copy; 2026 Wisata Pantai Melasti Bali. All Rights Reserved.</p>
</footer>

</body>
</html>