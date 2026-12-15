<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <style>
        .orders-page {
            padding: 40px 0;
            max-width: 1000px;
        }

        .orders-title {
            margin-bottom: 25px;
        }

        .order-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .order-header, .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .order-header {
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .order-products {
            padding: 15px 0;
        }

        .order-product {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 8px 0;
        }

        .order-status {
            display: inline-block;
            padding: 7px 13px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
        }

        .empty-orders {
            text-align: center;
            background: white;
            padding: 45px 20px;
            border-radius: 12px;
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
            <a href="{{ route('customer.orders.index') }}" class="active">Pesanan Saya</a>
            <a href="{{ route('cart.index') }}">Keranjang</a>
        </nav>
    </div>
</header>

<main class="container orders-page">

    <h1 class="orders-title">Riwayat Pesanan Saya</h1>

    @if ($orders->isEmpty())

        <div class="empty-orders">
            <h2>Belum Ada Pesanan</h2>
            <p>Kamu belum memiliki riwayat pesanan.</p>

            <a href="{{ route('catalog.index') }}" class="btn btn--primary">
                Mulai Belanja
            </a>
        </div>

    @else

        @foreach ($orders as $order)

            <div class="order-card">

                <div class="order-header">
                    <div>
                        <strong>{{ $order->order_code }}</strong>
                        <p>
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <span class="order-status">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="order-products">

                    @foreach ($order->items as $item)
                        <div class="order-product">
                            <span>
                                {{ $item->product->name }}
                                ({{ $item->quantity }} item)
                            </span>

                            <strong>
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach

                </div>

                <div class="order-footer">
                    <div>
                        <small>Total Belanja</small>
                        <h3>
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </h3>
                    </div>

                    <a href="{{ route('customer.orders.show', $order->id) }}"
                       class="btn btn--primary">
                        Lihat Detail
                    </a>
                </div>

            </div>

        @endforeach

    @endif

</main>

<footer class="footer">
    <div class="container footer__inner">
        <p>&copy; 2026 Oemah Ayam Biru. Semua Hak Dilindungi.</p>
    </div>
</footer>

</body>
</html>
