<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Glad 2 Glow - Skincare & Skin Analysis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/logo/syifa.png') }}" />

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/LineIcons.2.0.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />

    <style>
        .preloader {
            display: none !important;
        }

        header, nav, a, button {
            position: relative;
            z-index: 10 !important;
        }

        /* WELCOME BEAUTIES — PUTIH, GLOWING, BERJALAN KE KANAN */
        .brand-text {
            font-family: 'Poppins', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 2px;
            display: inline-block;
            white-space: nowrap;
            animation: moveRight 9s linear infinite;
            text-shadow: 0 0 10px #ff7ce5, 0 0 20px #ff9bf0, 0 0 35px #ffc8fa;
        }

        @keyframes moveRight {
            0% { transform: translateX(-120%); }
            100% { transform: translateX(120%); }
        }

        @media (max-width: 576px) {
            .brand-text {
                font-size: 22px;
            }
        }
    </style>

</head>

<body>

    <!-- Header -->
    <header class="header navbar-area">
        <div class="container">
            <nav class="navbar navbar-expand-lg">

                <!-- LOGO: WELCOME BEAUTIES BERJALAN -->
                <a class="navbar-brand brand-text" href="#home">WELCOME BEAUTIES ✨</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                    <ul id="nav" class="navbar-nav ms-auto">
                        <li class="nav-item"><a href="#home" class="active">Home</a></li>
                        <li class="nav-item"><a href="#features">Fitur</a></li>
                        <li class="nav-item"><a href="https://instagram.com/glad2glow" target="_blank">Tentang</a></li>
                        <li class="nav-item"><a href="https://instagram.com/glad2glow" target="_blank">Kontak</a></li>
                    </ul>
                </div>

                <div class="button">
                    <a href="https://instagram.com/glad2glow" target="_blank" class="btn">Mulai Cek Kulit</a>
                </div>

            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero-area" id="home">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="wow fadeInLeft" data-wow-delay=".4s">
                            Cek perawatan kulit melalui aplikasi.
                        </h1>
                        <p class="wow fadeInLeft" data-wow-delay=".6s">
                            Cek kondisi kulit dan dapatkan rekomendasi skincare yang paling cocok untukmu.
                            Semua khusus untuk pengguna Glad 2 Glow.
                        </p>
                        <div class="button wow fadeInLeft" data-wow-delay=".8s">
                            <a href="https://instagram.com/glad2glow" target="_blank" class="btn">Mulai Sekarang</a>
                        </div>
                    </div>
                </div>

                <!-- HERO GAMBAR -->
                <div class="col-lg-6">
                    <div class="hero-image wow fadeInRight" data-wow-delay=".4s">
                        <img src="{{ asset('assets/images/hero/baru.svg') }}" alt="">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features section" id="features">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Personalized Skin Check</h3>
                        <p>Glad 2 Glow membantu kamu mengetahui kondisi kulit secara cepat dan akurat.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Daily Glow Routine</h3>
                        <p>Panduan perawatan harian yang simpel untuk kulit sehat dan glowing.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Moisture & Barrier Protection</h3>
                        <p>Jaga kelembapan dan perkuat skin barrier kamu setiap hari.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Acne & Dark Spot Care</h3>
                        <p>Solusi jerawat dan noda hitam tanpa membuat kulit iritasi.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Brightening Formula</h3>
                        <p>Mencerahkan kulit secara bertahap untuk hasil glowing alami.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="single-feature">
                        <h3>Progress Tracking</h3>
                        <p>Pantau perkembangan kulitmu dari waktu ke waktu.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="call-action">
        <div class="container">
            <h2 class="wow fadeInUp">Gunakan versi lengkap Glad 2 Glow</h2>
            <p class="wow fadeInUp">Dapatkan fitur analisis kulit lengkap & rekomendasi skincare yang lebih personal.</p>
            <a href="https://instagram.com/glad2glow" target="_blank" class="btn wow fadeInUp">Coba Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>Glad 2 Glow – membantu merawat kulit dengan tepat</p>
    </footer>

    <!-- Script -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
