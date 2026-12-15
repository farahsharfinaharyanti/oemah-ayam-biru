<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <style>
        .cart-page {
            padding: 40px 0;
        }

        .cart-title {
            margin-bottom: 25px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            margin-bottom: 15px;
            background: white;
            border-radius: 12px;
            border: 1px solid #ddd;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-info {
            flex: 1;
        }

        .cart-info h3 {
            margin: 0 0 8px;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }

        .quantity-form input {
            width: 65px;
            padding: 8px;
        }

        .cart-summary {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            margin-top: 25px;
            text-align: right;
        }

        .cart-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-delete {
            border: none;
            background: #dc3545;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .empty-cart {
            padding: 50px 20px;
            text-align: center;
            background: white;
            border-radius: 12px;
        }

        @media (max-width: 600px) {
            .cart-item {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .cart-item img {
                width: 75px;
                height: 75px;
            }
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
            <a href="{{ route('catalog.index') }}">Produk</a>
            <a href="{{ route('about') }}">Tentang Kami</a>
            <a href="{{ route('contact') }}">Kontak</a>
            <a href="{{ route('cart.index') }}" class="active">Keranjang</a>
        </nav>
    </div>
</header>

<main class="container cart-page">

    <h1 class="cart-title">Keranjang Belanja</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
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

        @foreach ($cart->items as $item)

            @php
                $subtotal = $item->quantity * $item->product->price;
                $total += $subtotal;
            @endphp

            <div class="cart-item">

                @if ($item->product->image)
                    <img src="{{ asset('storage/' . $item->product->image) }}"
                         alt="{{ $item->product->name }}">
                @else
                    <div style="font-size: 50px;">🥚</div>
                @endif

                <div class="cart-info">
                    <h3>{{ $item->product->name }}</h3>

                    <p>
                        Rp{{ number_format($item->product->price, 0, ',', '.') }}
                        / {{ $item->product->unit_description ?? 'unit' }}
                    </p>

                    <p>
                        Subtotal:
                        <strong>
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </p>

                    <form action="{{ route('cart.update', $item->id) }}"
                          method="POST"
                          class="quantity-form">

                        @csrf
                        @method('PATCH')

                        <label>Jumlah:</label>

                        <input type="number"
                               name="quantity"
                               value="{{ $item->quantity }}"
                               min="1"
                               max="{{ $item->product->stock?->quantity ?? 0 }}"
                               required>

                        <button type="submit" class="btn btn--primary">
                            Update
                        </button>
                    </form>
                </div>

                <form action="{{ route('cart.destroy', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn-delete">
                        Hapus
                    </button>
                </form>

            </div>

        @endforeach

        <div class="cart-summary">
            <h2>
                Total Belanja:
                Rp{{ number_format($total, 0, ',', '.') }}
            </h2>

            <div class="cart-actions">
    <a href="{{ route('catalog.index') }}" class="btn btn--secondary">
        Lanjut Belanja
    </a>

    <a href="{{ route('checkout.index') }}" class="btn btn--primary">
        Checkout
    </a>
</div>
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
