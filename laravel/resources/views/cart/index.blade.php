<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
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
            <a href="{{ route('contact') }}">Kontak</a>
            <a href="{{ route('cart.index') }}" class="active">Keranjang</a>
        </nav>
    </div>
</header>

<main class="container cart-page">

    <h1>Keranjang Belanja</h1>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($cart->items->isEmpty())

        <div class="empty-cart">
            <h2>Keranjang masih kosong</h2>
            <p>Yuk, pilih produk telur omega favoritmu.</p>

            <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                Lihat Produk
            </a>
        </div>

    @else

        @php
            $total = 0;
        @endphp

        <div class="cart-table">

            <div class="cart-row cart-row--head">
                <span>PRODUK</span>
                <span>HARGA</span>
                <span>JUMLAH</span>
                <span>SUBTOTAL</span>
                <span></span>
            </div>

            @foreach ($cart->items as $item)

                @php
                    $subtotal = $item->quantity * $item->product->price;
                    $total += $subtotal;
                @endphp

                <div class="cart-row">

                    <div class="cart-product">
                        <div class="cart-product__img">
                            @if ($item->product->image)
                                <img
                                    src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="{{ $item->product->name }}"
                                >
                            @else
                                <span>🥚</span>
                            @endif
                        </div>

                        <div>
                            <div class="cart-product__name">
                                {{ $item->product->name }}
                            </div>

                            <div class="cart-product__sub">
                                {{ $item->product->unit_description ?? 'Unit' }}
                            </div>
                        </div>
                    </div>

                    <div class="cart-price">
                        Rp{{ number_format($item->product->price, 0, ',', '.') }}
                    </div>

                    <div>
                        <form action="{{ route('cart.update', $item->id) }}"
                              method="POST"
                              class="stepper">
                            @csrf
                            @method('PATCH')

                            <input
                                type="number"
                                name="quantity"
                                value="{{ $item->quantity }}"
                                min="1"
                                max="{{ $item->product->stock?->quantity ?? 0 }}"
                                aria-label="Jumlah produk"
                                required
                            >

                            <button type="submit" aria-label="Update jumlah">
                                ✓
                            </button>
                        </form>
                    </div>

                    <div class="cart-sub">
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </div>

                    <form action="{{ route('cart.destroy', $item->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="cart-trash"
                                aria-label="Hapus produk">
                            ✕
                        </button>
                    </form>

                </div>

            @endforeach

        </div>

        <a href="{{ route('catalog.index') }}" class="cart-back">
            ← Lanjut Belanja
        </a>

        <div class="summary">
            <div class="summary__title">
                Ringkasan Belanja
            </div>

            <div class="summary__row">
                <span>Total Produk</span>
                <b>{{ $cart->items->sum('quantity') }} item</b>
            </div>

            <div class="summary__total">
                <span>Total Belanja</span>
                <b>Rp{{ number_format($total, 0, ',', '.') }}</b>
            </div>

            <a href="{{ route('checkout.index') }}" class="btn btn--primary">
                Lanjut ke Checkout
            </a>
        </div>

    @endif

</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
