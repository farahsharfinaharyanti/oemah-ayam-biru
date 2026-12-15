<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pesanan-admin.css') }}">
</head>
<body>

<div class="admin">
    <aside class="admin-sidebar">
        <div class="brand">
            <span class="brand__name">Oemah Ayam Biru</span>
            <span class="brand__tag">Admin Panel</span>
        </div>

        <nav class="admin-menu">
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('orders.index') }}" class="active">Pesanan</a>
            <a href="{{ route('stocks.index') }}">Stok</a>
            <a href="{{ route('users.index') }}">Pengguna</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Manajemen Pesanan</strong>
            <span>Oemah Ayam Biru</span>
        </header>

        <div class="admin-content">
            <div class="admin-head">
                <div>
                    <h1>Detail Pesanan</h1>
                    <p>Informasi lengkap pesanan {{ $order->order_code }}.</p>
                </div>

                <a href="{{ route('orders.edit', $order->id) }}"
                   class="btn btn--primary">
                    Edit Pesanan
                </a>
            </div>

            @if (session('success'))
                <div class="order-alert order-alert--success">
                    {{ session('success') }}
                </div>
            @endif

            <section class="panel order-detail-panel">
                <div class="panel__title">Informasi Pesanan</div>

                <div class="order-detail-grid">
                    <div class="order-detail-item">
                        <span>Kode Pesanan</span>
                        <strong>{{ $order->order_code }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Pelanggan</span>
                        <strong>{{ $order->user->name }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Alamat Pengiriman</span>
                        <strong>{{ $order->shipping_address }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Metode Pengiriman</span>
                        <strong>{{ $order->shipping_method }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Metode Pembayaran</span>
                        <strong>{{ $order->payment_method }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Status Pesanan</span>
                        <strong>
                            <span class="order-status">
                                {{ ucfirst($order->status) }}
                            </span>
                        </strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Nomor Resi</span>
                        <strong>{{ $order->tracking_number ?? '-' }}</strong>
                    </div>

                    <div class="order-detail-item">
                        <span>Catatan</span>
                        <strong>{{ $order->notes ?? '-' }}</strong>
                    </div>
                </div>
            </section>

            <section class="panel order-detail-panel">
                <div class="panel__title">Rincian Produk</div>

                <div class="table-wrap">
                    <table class="table order-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>

                                    <td>
                                        Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $item->quantity }}</td>

                                    <td class="order-total">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="order-grand-total">
                    <span>Total Pesanan</span>
                    <strong>
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </section>

            <div class="order-detail-actions">
                <a href="{{ route('orders.index') }}" class="btn btn--secondary">
                    Kembali ke Daftar Pesanan
                </a>
            </div>
        </div>
    </main>
</div>

</body>
</html>