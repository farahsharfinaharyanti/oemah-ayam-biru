<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <style>
        .detail-page {
            max-width: 850px;
            margin: 40px auto;
            padding: 20px;
        }

        .detail-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
        }

        .product-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .total {
            text-align: right;
            margin-top: 20px;
        }

        .review-form {
            margin-top: 15px;
        }

        .review-form select,
        .review-form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-family: inherit;
        }

        .review-form button {
            margin-top: 12px;
        }

        .review-message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 7px;
        }

        .review-success {
            color: green;
            background: #e8f5e9;
        }

        .review-error {
            color: #dc3545;
            background: #fce8e8;
        }

        .reviewed {
            color: green;
            font-weight: bold;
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
            <a href="{{ route('customer.orders.index') }}">Pesanan Saya</a>
        </nav>
    </div>
</header>

<main class="container detail-page">

    <a href="{{ route('customer.orders.index') }}">
        &larr; Kembali ke Pesanan
    </a>

    <h1>Detail Pesanan</h1>

    @if (session('success'))
        <div class="review-message review-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="review-message review-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="detail-card">

        <h2>Informasi Pesanan</h2>

        <div class="detail-row">
            <span>Kode Pesanan</span>
            <strong>{{ $order->order_code }}</strong>
        </div>

        <div class="detail-row">
            <span>Tanggal Pesanan</span>
            <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
        </div>

        <div class="detail-row">
            <span>Status Pesanan</span>
            <span class="status">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="detail-row">
            <span>Metode Pengiriman</span>
            <strong>{{ $order->shipping_method }}</strong>
        </div>

        <div class="detail-row">
            <span>Alamat Pengiriman</span>
            <strong>{{ $order->shipping_address }}</strong>
        </div>

        @if ($order->tracking_number)
            <div class="detail-row">
                <span>Nomor Resi</span>
                <strong>{{ $order->tracking_number }}</strong>
            </div>
        @endif

        @if ($order->notes)
            <div class="detail-row">
                <span>Catatan</span>
                <strong>{{ $order->notes }}</strong>
            </div>
        @endif

    </div>

    <div class="detail-card">

        <h2>Detail Produk</h2>

        @foreach ($order->items as $item)
            <div class="product-row">
                <strong>{{ $item->product->name }}</strong>

                <p>
                    {{ $item->quantity }} x
                    Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                </p>

                <strong>
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @endforeach

        <div class="total">
            <h2>
                Total:
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    <div class="detail-card">

        <h2>Informasi Pembayaran</h2>

        @if ($order->payment)
            <div class="detail-row">
                <span>Metode Pembayaran</span>
                <strong>{{ strtoupper($order->payment->payment_method) }}</strong>
            </div>

            <div class="detail-row">
                <span>Status Pembayaran</span>
                <strong>{{ ucfirst($order->payment->status) }}</strong>
            </div>

            @if ($order->payment->proof_image)
                <p>Bukti Pembayaran:</p>

                <img src="{{ asset('storage/' . $order->payment->proof_image) }}"
                     alt="Bukti Pembayaran"
                     style="max-width: 250px; border-radius: 8px;">
            @endif
        @else
            <p>Informasi pembayaran belum tersedia.</p>
        @endif

    </div>

    @if ($order->status === 'selesai')
        <div class="detail-card">

            <h2>Beri Ulasan Produk</h2>
            <p>Bagikan pengalaman kamu setelah menerima pesanan.</p>

            @foreach ($order->items as $item)

                @php
                    $alreadyReviewed = \App\Models\Review::where('order_id', $order->id)
                        ->where('product_id', $item->product_id)
                        ->exists();
                @endphp

                <div class="product-row">

                    <h3>{{ $item->product->name }}</h3>

                    @if ($alreadyReviewed)

                        <p class="reviewed">
                            ✓ Ulasan sudah dikirim.
                        </p>

                    @else

                        <form action="{{ route('reviews.store', $order->id) }}"
                              method="POST"
                              class="review-form">

                            @csrf

                            <input type="hidden"
                                   name="product_id"
                                   value="{{ $item->product_id }}">

                            <label>Rating:</label>

                            <select name="rating" required>
                                <option value="">Pilih rating</option>
                                <option value="5">5 - Sangat Baik</option>
                                <option value="4">4 - Baik</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Kurang</option>
                                <option value="1">1 - Sangat Kurang</option>
                            </select>

                            <br><br>

                            <label>Komentar:</label>

                            <textarea name="comment"
                                      rows="3"
                                      maxlength="1000"
                                      placeholder="Tulis pengalaman kamu..."></textarea>

                            <button type="submit" class="btn btn--primary">
                                Kirim Ulasan
                            </button>

                        </form>

                    @endif

                </div>

            @endforeach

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
