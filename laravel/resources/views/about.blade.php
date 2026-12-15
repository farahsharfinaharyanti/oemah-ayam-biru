<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container navbar__inner">
            <a href="/" class="brand">
                <img src="{{ asset('images/logo-oemah.png') }}"
                alt="Logo Oemah Ayam Biru"
                class="brand__logo">
                <span>
                    <span class="brand__name">Oemah Ayam Biru</span>
                    <span class="brand__tag">Telur Ayam Kampung Omega</span>
                </span>
            </a>

            <nav class="nav-links">
                <a href="/">Beranda</a>
                <a href="{{ route('catalog.index') }}">Produk</a>
                <a href="{{ route('about') }}" class="active">Tentang Kami</a>
                <a href="{{ route('contact') }}">Kontak</a>
            </nav>
        </div>
    </header>

    <main class="page container">

        <div class="breadcrumb">
            <a href="/">Beranda</a> / Tentang Kami
        </div>

        <h1 class="page-title">Tentang Kami</h1>
        <p class="page-subtitle">
            Mengenal lebih dekat Oemah Ayam Biru.
        </p>

        <section class="about">

           <div class="about__visual">
    <img
        src="{{ asset('images/telur-omega.jpg') }}"
        alt="Telur Ayam Kampung Omega"
        class="about__image"
    >

    <div class="about__label">OEMAH AYAM BIRU</div>

    <p class="about__caption">
        TELUR AYAM KAMPUNG OMEGA
    </p>
</div>

            <div class="about__body">
                <h2 class="about__title">
                    Tentang Oemah Ayam Biru
                </h2>

                <p class="about__tagline">
                    Peternakan Ayam Kampung dan Penjualan Telur Omega
                </p>

                <p>
                    Oemah Ayam Biru merupakan usaha yang bergerak
                    di bidang peternakan ayam kampung dan penjualan
                    telur ayam kampung omega.
                </p>

                <p>
                    Kami berkomitmen menyediakan telur ayam kampung
                    berkualitas dengan memperhatikan pemeliharaan
                    ternak dan kualitas pakan.
                </p>
            </div>

        </section>

        <section class="section">
            <h2 class="section__title">Komitmen Kami</h2>
            <p class="section__sub">
                Hal-hal yang menjadi perhatian kami dalam menjalankan usaha.
            </p>

            <div class="values">

                <div class="value">
                    <div class="value__icon">🥚</div>
                    <h3 class="value__title">Produk Berkualitas</h3>
                    <p class="value__text">
                        Menyediakan telur ayam kampung berkualitas
                        bagi pelanggan.
                    </p>
                </div>

                <div class="value">
                    <div class="value__icon">🐔</div>
                    <h3 class="value__title">Pemeliharaan Ternak</h3>
                    <p class="value__text">
                        Memperhatikan pemeliharaan ayam kampung
                        dengan baik.
                    </p>
                </div>

                <div class="value">
                    <div class="value__icon">🌿</div>
                    <h3 class="value__title">Kualitas Pakan</h3>
                    <p class="value__text">
                        Memperhatikan kualitas pakan untuk
                        mendukung pemeliharaan ternak.
                    </p>
                </div>

            </div>
        </section>

    </main>

    <footer class="footer">
        <div class="container footer__inner">
            <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
