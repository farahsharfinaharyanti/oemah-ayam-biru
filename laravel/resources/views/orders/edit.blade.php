<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Oemah Ayam Biru</title>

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
                    <h1>Edit Pesanan</h1>
                    <p>Perbarui informasi pesanan {{ $order->order_code }}.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="order-alert order-alert--error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <section class="panel order-form-panel">
                <div class="panel__title">Formulir Edit Pesanan</div>

                <form action="{{ route('orders.update', $order->id) }}"
                      method="POST" class="order-form">
                    @csrf
                    @method('PUT')

                    <div class="order-form-grid">
                        <div class="order-field order-field--full">
                            <label for="shipping_address">Alamat Pengiriman</label>
                            <textarea name="shipping_address" id="shipping_address" rows="3">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                        </div>

                        <div class="order-field">
                            <label for="shipping_method">Metode Pengiriman</label>
                            <input type="text" name="shipping_method" id="shipping_method"
                                   value="{{ old('shipping_method', $order->shipping_method) }}">
                        </div>

                        <div class="order-field">
                            <label for="payment_method">Metode Pembayaran</label>
                            <input type="text" name="payment_method" id="payment_method"
                                   value="{{ old('payment_method', $order->payment_method) }}">
                        </div>

                        <div class="order-field">
                            <label for="status">Status Pesanan</label>
                            <select name="status" id="status">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $order->status) == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="order-field">
                            <label for="tracking_number">Nomor Resi</label>
                            <input type="text" name="tracking_number" id="tracking_number"
                                   value="{{ old('tracking_number', $order->tracking_number) }}">
                        </div>

                        <div class="order-field order-field--full">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="order-form-actions">
                        <a href="{{ route('orders.show', $order->id) }}"
                           class="btn btn--secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn--primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

</body>
</html>