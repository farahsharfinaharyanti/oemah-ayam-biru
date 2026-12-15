<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">

    <style>
        .reviews {
            margin-top: 40px;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
        }

        .reviews__summary {
            padding: 15px;
            background: #f5f8f3;
            border-radius: 8px;
            margin: 15px 0;
        }

        .reviews__rating {
            color: #e5a000;
            font-size: 24px;
            font-weight: bold;
        }

        .review-item {
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-item__name {
            font-weight: bold;
        }

        .review-item__stars {
            color: #e5a000;
            font-size: 19px;
            margin: 5px 0;
        }

        .review-item__date {
            color: #888;
            font-size: 13px;
        }

        .review-item__comment {
            margin-top: 8px;
        }

        .reviews__empty {
            color: #777;
            padding: 15px 0;
        }
    </style>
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

                @if (($product->stock?->quantity ?? 0) > 0 && $product->is_active)

                    <form action="{{ route('cart.store', $product->id) }}" method="POST">
                        @csrf

                        <label for="quantity">Jumlah:</label>

                        <input type="number"
                               id="quantity"
                               name="quantity"
                               value="1"
                               min="1"
                               max="{{ $product->stock->quantity }}"
                               required>

                        <button type="submit" class="btn btn--primary">
                            Tambah ke Keranjang
                        </button>
                    </form>

                @else
                    <p style="color: red;">Maaf, produk sedang habis.</p>
                @endif

                <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                    Kembali ke Katalog
                </a>

            </div>
            
        </div>
    </div>

    <!-- ULASAN PELANGGAN -->
    <section class="reviews">

        <h2>Ulasan Pelanggan</h2>

        <div class="reviews__summary">
            <div class="reviews__rating">
                ★ {{ number_format($averageRating, 1) }} / 5
            </div>

            <p>
                Berdasarkan {{ $reviews->count() }} ulasan pelanggan.
            </p>
        </div>

        @forelse ($reviews as $review)

            <div class="review-item">

                <div class="review-item__name">
                    {{ $review->user->name ?? 'Pelanggan' }}
                </div>

                <div class="review-item__stars">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </div>

                <div class="review-item__comment">
                    {{ $review->comment ?? 'Tidak ada komentar.' }}
                </div>

                <div class="review-item__date">
                    {{ $review->created_at->format('d-m-Y') }}
                </div>

            </div>

        @empty

            <p class="reviews__empty">
                Belum ada ulasan untuk produk ini.
            </p>

        @endforelse

    </section>

</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
