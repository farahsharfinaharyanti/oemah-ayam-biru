<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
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
            <a href="{{ route('catalog.index') }}" class="active">Produk</a>
            <a href="{{ route('about') }}">Tentang Kami</a>
            <a href="{{ route('contact') }}">Kontak</a>
        </nav>
    </div>
</header>

<main class="page container">

    <a href="{{ route('catalog.index') }}" class="back-link">
        ← Kembali ke Katalog
    </a>

    <div class="detail">

        <div class="gallery">
            <div class="gallery__main">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @else
                    <span style="font-size:100px;">🥚</span>
                @endif
            </div>
        </div>

        <div class="detail__content">

            <span class="badge badge--success">
                {{ $product->category ?? 'Produk' }}
            </span>

            <h1 class="detail__name">{{ $product->name }}</h1>

            <div class="detail__price">
                Rp{{ number_format($product->price, 0, ',', '.') }}
                <small>/ {{ $product->unit_description ?? 'unit' }}</small>
            </div>

            <p class="detail__desc">
                {{ $product->description ?? 'Belum ada deskripsi produk.' }}
            </p>

            <div class="spec">
                <h3 class="spec__title">Informasi Produk</h3>

                <div class="spec__row">
                    <span>Nama Produk</span>
                    <span>{{ $product->name }}</span>
                </div>

                <div class="spec__row">
                    <span>Kategori</span>
                    <span>{{ $product->category ?? '-' }}</span>
                </div>

                <div class="spec__row">
                    <span>Satuan</span>
                    <span>{{ $product->unit_description ?? 'unit' }}</span>
                </div>

                <div class="spec__row">
                    <span>Stok</span>
                    <span>{{ $product->stock?->quantity ?? 0 }}</span>
                </div>

                <div class="spec__row">
                    <span>Status</span>
                    <span>
                        {{ ($product->stock?->quantity ?? 0) > 0 ? 'Tersedia' : 'Habis' }}
                    </span>
                </div>
            </div>

            <div class="buy">
                <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                    Kembali ke Katalog
                </a>
            </div>

        </div>
    </div>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
