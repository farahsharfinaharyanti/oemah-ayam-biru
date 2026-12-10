<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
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

        <div class="breadcrumb">
            <a href="/">Beranda</a> / Katalog Produk
        </div>

        <div class="catalog-head">
            <div>
                <h1 class="page-title">Katalog Produk</h1>
                <p class="page-subtitle">
                    Temukan telur ayam kampung berkualitas dari Oemah Ayam Biru.
                </p>
            </div>
        </div>

        <div class="catalog">

            <aside class="sidebar">
                <h3 class="sidebar__title">Filter Produk</h3>

                <form action="{{ route('catalog.index') }}" method="GET">

                    <div class="field">
                        <label for="category">Kategori Produk</label>

                        <select name="category" id="category" class="select">
                            <option value="">Semua Kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn--primary btn--block">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('catalog.index') }}"
                       class="btn btn--outline btn--block"
                       style="margin-top: 8px;">
                        Reset Filter
                    </a>
                </form>

                <p class="sidebar__note">
                    Pilih kategori untuk melihat produk sesuai kebutuhan Anda.
                </p>
            </aside>

            <section>
                <p class="result-info">
                    Berikut produk yang tersedia di Oemah Ayam Biru.
                </p>

                <div class="product-grid">

                    @forelse ($products as $product)

                        <article class="product-card">

                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="product-card__img">
                            @else
                                <div class="product-card__img">
                                    🥚
                                </div>
                            @endif

                            <div class="product-card__tag">
                                {{ $product->category ?? 'Produk' }}
                            </div>

                            <h3 class="product-card__name">
                                {{ $product->name }}
                            </h3>

                            <p>
                                {{ $product->description ?? 'Belum ada deskripsi.' }}
                            </p>

                            <div class="product-card__foot">
                                <div>
                                    <div class="price">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </div>

                                    <span class="product-card__unit">
                                        / {{ $product->unit_description ?? 'unit' }}
                                    </span>
                                </div>
                            </div>

                            <p>
                                Stok:
                                <strong>
                                    {{ $product->stock?->quantity ?? 0 }}
                                </strong>

                                @if (($product->stock?->quantity ?? 0) > 0)
                                    <span class="badge badge--success">Tersedia</span>
                                @else
                                    <span class="badge badge--danger">Habis</span>
                                @endif
                            </p>

                            <a href="{{ route('products.customer.show', $product->id) }}"
                               class="btn btn--primary btn--block">
                                Lihat Detail
                            </a>

                        </article>

                    @empty
                        <p>Belum ada produk yang tersedia.</p>
                    @endforelse

                </div>
            </section>

        </div>

        <section class="cta-bar">
            <div>
                <h3 class="cta-bar__title">
                    Temukan Produk Pilihan Anda
                </h3>
                <p class="cta-bar__text">
                    Lihat berbagai produk telur ayam kampung dari Oemah Ayam Biru.
                </p>
            </div>

            <a href="/" class="btn btn--accent">
                Kembali ke Beranda
            </a>
        </section>

    </main>

    <footer class="footer">
        <div class="container footer__inner">
            <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
