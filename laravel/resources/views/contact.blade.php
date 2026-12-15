<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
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
            <a href="{{ route('about') }}">Tentang Kami</a>
            <a href="{{ route('contact') }}" class="active">Kontak</a>
        </nav>
    </div>
</header>

<main class="contact-page">
    <div class="container">

        <div class="breadcrumb">
            <a href="/">Beranda</a> / Kontak
        </div>

        <h1 class="contact-title">Layanan Pelanggan</h1>
        <p class="contact-subtitle">
            Tanya produk atau diskusikan pesanan. Tim Oemah Ayam Biru siap mendengarkan.
        </p>

        <div class="contact">

            <div class="contact-info">

                <div class="info-item">
                    <span class="info-item__icon">🏠</span>
                    <div>
                        <div class="info-item__label">Lokasi Usaha</div>
                        <div class="info-item__value">Purwokerto, Banyumas</div>
                        <div class="info-item__sub">
                            Hubungi pihak usaha untuk informasi lokasi kunjungan.
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-item__icon">🥚</span>
                    <div>
                        <div class="info-item__label">Produk</div>
                        <div class="info-item__value">Telur Ayam Kampung Omega</div>
                        <div class="info-item__sub">
                            Informasi produk, harga, dan ketersediaan telur.
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-item__icon">💬</span>
                    <div>
                        <div class="info-item__label">Layanan Pemesanan</div>
                        <div class="info-item__value">
                            WhatsApp dan pembelian langsung
                        </div>
                        <div class="info-item__sub">
                            Tanyakan informasi pemesanan kepada pihak usaha.
                        </div>
                    </div>
                </div>

                <div class="map">
                    <span class="map__block map__block--a"></span>
                    <span class="map__block map__block--b"></span>
                    <span class="map__block map__block--c"></span>
                    <span class="map__road-w"></span>
                    <span class="map__road-v"></span>
                    <span class="map__road-h"></span>
                    <span class="map__label map__label--1">Purwokerto</span>
                    <span class="map__label map__label--2">Banyumas</span>
                    <span class="map__chip">Oemah Ayam Biru</span>

                    <span class="map__pin">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                </div>

                <div class="service-note">
                    <span>🚚</span>
                    <div>
                        <div class="service-note__title">
                            Melayani Purwokerto dan sekitarnya
                        </div>
                        <div class="service-note__text">
                            Tanyakan jangkauan pengiriman dan jadwal yang sesuai sebelum memesan.
                        </div>
                    </div>
                </div>

            </div>

            <!-- FORM PESAN -->
            <form class="form-card" method="POST"
                  action="{{ route('contact.store') }}" id="contact-form">

                @csrf

                <h2 class="form-card__title">Kirim pesan untuk kami</h2>

                @if ($errors->any())
                    <div class="form-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input class="input" id="nama" name="nama"
                           type="text" value="{{ old('nama') }}"
                           placeholder="Masukkan nama Anda" required>
                </div>

                <div class="field">
                    <label for="email">Alamat email</label>
                    <input class="input" id="email" name="email"
                           type="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>

                <div class="field">
                    <label for="wa">Nomor WhatsApp (opsional)</label>
                    <input class="input" id="wa" name="wa"
                           type="tel" value="{{ old('wa') }}"
                           placeholder="08xx xxxx xxxx">
                </div>

                <div class="field">
                    <label for="pesan">Pesan Anda</label>
                    <textarea class="textarea" id="pesan" name="pesan"
                              placeholder="Tulis pertanyaan Anda di sini..."
                              required>{{ old('pesan') }}</textarea>
                </div>

                <p class="form-card__note">
                    Data Anda digunakan untuk menyimpan dan menanggapi pesan.
                </p>

                <button class="btn btn--primary btn--block" type="submit">
                    Kirim Pesan
                </button>

            </form>

        </div>
    </div>
</main>

<!-- POP-UP BERHASIL -->
<div class="modal-backdrop" id="modal-sukses">
    <div class="modal">
        <button class="modal__close" type="button"
                onclick="document.getElementById('modal-sukses').classList.remove('open')">
            ×
        </button>

        <div class="modal__icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </div>

        <h3 class="modal__title">Pesan Berhasil Dikirim!</h3>

        <p class="modal__text">
            Terima kasih telah menghubungi Oemah Ayam Biru.
            Pesan Anda berhasil disimpan.
        </p>

        <button class="btn btn--primary btn--block" type="button"
                onclick="document.getElementById('modal-sukses').classList.remove('open')">
            Tutup
        </button>
    </div>
</div>

@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('modal-sukses').classList.add('open');
    });
</script>
@endif

<footer class="footer">
    <div class="footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
