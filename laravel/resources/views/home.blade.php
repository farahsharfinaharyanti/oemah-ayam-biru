<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oemah Ayam Biru</title>

   <link rel="stylesheet" href="{{ secure_asset('css/base.css') }}">
<link rel="stylesheet" href="{{ secure_asset('css/beranda.css') }}">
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
                <a href="/" class="active">Beranda</a>
                <a href="{{ route('catalog.index') }}">Produk</a>
                <a href="{{ route('about') }}">Tentang Kami</a>
                <a href="{{ route('contact') }}">Kontak</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <section class="hero container">
            <div class="hero__content">
                <span class="hero__badge">Telur Ayam Kampung Omega</span>

                <h1 class="hero__title">
                    Telur Berkualitas untuk
                    <span>Keluarga Anda</span>
                </h1>

                <p class="hero__text">
                    Nikmati telur ayam kampung omega yang berkualitas
                    untuk melengkapi kebutuhan pangan keluarga Anda
                    setiap hari.
                </p>

                <div class="hero__actions">
                    <a href="{{ route('catalog.index') }}" class="btn btn--accent">
                        Lihat Katalog Produk
                    </a>
                </div>
            </div>

           <div class="hero__visual">
    <img src="{{ asset('images/telur-omega.jpg') }}"
         alt="Telur Ayam Kampung Omega"
         class="hero__image">

    <p class="hero__caption">Telur Ayam Kampung Omega</p>

    <div class="hero__rating">
        <span class="star">★</span>
        <b>Produk Berkualitas</b>
    </div>
</div>
        </section>

        <section class="section container">
            <div class="section__head">
                <h2 class="section__title">
                    Mengapa Memilih Oemah Ayam Biru?
                </h2>
                <p class="section__sub">
                    Kualitas dan kepuasan pelanggan menjadi prioritas kami.
                </p>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature__icon">🥚</div>
                    <h3 class="feature__title">Produk Berkualitas</h3>
                    <p class="feature__text">
                        Telur ayam kampung omega yang dipilih dengan
                        memperhatikan kualitas.
                    </p>
                </div>

                <div class="feature">
                    <div class="feature__icon">🌿</div>
                    <h3 class="feature__title">Bernutrisi</h3>
                    <p class="feature__text">
                        Menjadi pilihan untuk melengkapi kebutuhan
                        pangan keluarga.
                    </p>
                </div>

                <div class="feature">
                    <div class="feature__icon">🛒</div>
                    <h3 class="feature__title">Pemesanan Mudah</h3>
                    <p class="feature__text">
                        Pelanggan dapat melihat produk dan melakukan
                        pemesanan melalui website.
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