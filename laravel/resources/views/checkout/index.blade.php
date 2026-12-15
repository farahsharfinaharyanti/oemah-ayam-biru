<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <style>
        .checkout-page {
            padding: 40px 0;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
        }

        .checkout-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .checkout-card h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .form-group textarea {
            min-height: 100px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 19px;
            font-weight: bold;
            margin-top: 20px;
        }

        .checkout-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .error-text {
            color: red;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .checkout-layout {
                grid-template-columns: 1fr;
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
            <a href="{{ route('cart.index') }}">Keranjang</a>
        </nav>
    </div>
</header>

<main class="container checkout-page">

    <h1>Checkout Pesanan</h1>
    <p>Lengkapi informasi pengiriman dan pembayaran.</p>

    @if (session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div class="error-text">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="checkout-layout">

            <div>

                <div class="checkout-card">
                    <h2>Informasi Pengiriman</h2>

                    <div class="form-group">
                        <label for="shipping_address">Alamat Lengkap</label>
                        <textarea id="shipping_address"
                                  name="shipping_address"
                                  placeholder="Masukkan alamat lengkap penerima..."
                                  required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="shipping_method">Metode Pengiriman</label>
                        <select name="shipping_method" id="shipping_method" required>
                            <option value="">Pilih pengiriman</option>
                            <option value="Ambil di Tempat"
                                {{ old('shipping_method') == 'Ambil di Tempat' ? 'selected' : '' }}>
                                Ambil di Tempat
                            </option>
                            <option value="Kurir"
                                {{ old('shipping_method') == 'Kurir' ? 'selected' : '' }}>
                                Kurir
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan (Opsional)</label>
                        <textarea id="notes"
                                  name="notes"
                                  placeholder="Catatan tambahan untuk pesanan...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="checkout-card">
                    <h2>Informasi Pembayaran</h2>

                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" required>
                            <option value="">Pilih pembayaran</option>
                            <option value="transfer"
                                {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>
                            <option value="qris"
                                {{ old('payment_method') == 'qris' ? 'selected' : '' }}>
                                QRIS
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="proof_image">Bukti Pembayaran (Opsional)</label>
                        <input type="file"
                               id="proof_image"
                               name="proof_image"
                               accept=".jpg,.jpeg,.png">
                        <small>Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    </div>
                </div>

            </div>

            <div class="checkout-card">
                <h2>Ringkasan Pesanan</h2>

                @foreach ($cart->items as $item)
                    <div class="summary-item">
                        <div>
                            <strong>{{ $item->product->name }}</strong>
                            <br>
                            <small>{{ $item->quantity }} x
                                Rp{{ number_format($item->product->price, 0, ',', '.') }}
                            </small>
                        </div>

                        <strong>
                            Rp{{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="summary-total">
                    <span>Total</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <button type="submit"
                        class="btn btn--primary checkout-button"
                        style="margin-top:25px;">
                    Buat Pesanan
                </button>

                <p style="text-align:center; margin-top:15px;">
                    <a href="{{ route('cart.index') }}">Kembali ke Keranjang</a>
                </p>
            </div>

        </div>
    </form>

</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
