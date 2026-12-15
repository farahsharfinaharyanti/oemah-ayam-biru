<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <style>
        .success-page {
            max-width: 750px;
            margin: 50px auto;
            padding: 20px;
        }

        .success-card {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 14px;
        }

        .success-icon {
            font-size: 65px;
            text-align: center;
        }

        .success-title {
            text-align: center;
            color: #198754;
        }

        .order-info {
            margin-top: 25px;
            padding: 20px;
            background: #f7f9fc;
            border-radius: 10px;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .product-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
            font-weight: bold;
        }

        .success-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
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
        </nav>
    </div>
</header>

<main class="container success-page">

    <div class="success-card">

        <div class="success-icon">✓</div>

        <h1 class="success-title">Pesanan Berhasil Dibuat!</h1>

        <p style="text-align:center;">
            Terima kasih sudah berbelanja di Oemah Ayam Biru.
            Pesanan kamu sudah berhasil disimpan.
        </p>

        <div class="order-info">

            <h2>Informasi Pesanan</h2>

            <div class="order-row">
                <span>Kode Pesanan</span>
                <strong>{{ $order->order_code }}</strong>
            </div>

            <div class="order-row">
                <span>Tanggal</span>
                <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
            </div>

            <div class="order-row">
                <span>Status Pesanan</span>
                <span class="status">{{ ucfirst($order->status) }}</span>
            </div>

            <div class="order-row">
                <span>Metode Pengiriman</span>
                <strong>{{ $order->shipping_method }}</strong>
            </div>

            <div class="order-row">
                <span>Metode Pembayaran</span>
                <strong>{{ strtoupper($order->payment->payment_method) }}</strong>
            </div>

            <div class="order-row">
                <span>Status Pembayaran</span>
                <strong>{{ ucfirst($order->payment->status) }}</strong>
            </div>

            <div class="order-row">
                <span>Alamat Pengiriman</span>
                <strong>{{ $order->shipping_address }}</strong>
            </div>

            <h3>Detail Produk</h3>

            @foreach ($order->items as $item)
                <div class="product-item">
                    <strong>{{ $item->product->name }}</strong>
                    <br>
                    <small>
                        {{ $item->quantity }} x
                        Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                    </small>

                    <p>
                        Subtotal:
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
            @endforeach

            <div class="order-row">
                <strong>Total Pembayaran</strong>
                <strong>
                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        <div class="success-actions">
            <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                Belanja Lagi
            </a>

            <a href="{{ route('home') }}" class="btn btn--primary">
                Kembali ke Beranda
            </a>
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
