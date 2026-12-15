<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan - Oemah Ayam Biru</title>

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
                    <h1>Tambah Pesanan</h1>
                    <p>Masukkan informasi pesanan pelanggan.</p>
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
                <div class="panel__title">Formulir Pesanan</div>

                <form action="{{ route('orders.store') }}" method="POST" class="order-form">
                    @csrf

                    <div class="order-form-grid">
                        <div class="order-field">
                            <label for="user_id">Pelanggan</label>
                            <select name="user_id" id="user_id">
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="order-field">
                            <label for="product_id">Produk</label>
                            <select name="product_id" id="product_id">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} - Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="order-field">
                            <label for="quantity">Jumlah</label>
                            <input type="number" name="quantity" id="quantity"
                                   value="{{ old('quantity', 1) }}">
                        </div>

                        <div class="order-field">
                            <label for="shipping_method">Metode Pengiriman</label>
                            <select name="shipping_method" id="shipping_method">
                                <option value="">-- Pilih Pengiriman --</option>
                                <option value="Kurir Toko" {{ old('shipping_method') == 'Kurir Toko' ? 'selected' : '' }}>Kurir Toko</option>
                                <option value="JNE" {{ old('shipping_method') == 'JNE' ? 'selected' : '' }}>JNE</option>
                                <option value="Ambil di Toko" {{ old('shipping_method') == 'Ambil di Toko' ? 'selected' : '' }}>Ambil di Toko</option>
                            </select>
                        </div>

                        <div class="order-field order-field--full">
                            <label for="shipping_address">Alamat Pengiriman</label>
                            <textarea name="shipping_address" id="shipping_address" rows="3">{{ old('shipping_address') }}</textarea>
                        </div>

                        <div class="order-field">
                            <label for="payment_method">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method">
                                <option value="">-- Pilih Pembayaran --</option>
                                <option value="Transfer Bank" {{ old('payment_method') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="COD" {{ old('payment_method') == 'COD' ? 'selected' : '' }}>COD</option>
                            </select>
                        </div>

                        <div class="order-field">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="order-form-actions">
                        <a href="{{ route('orders.index') }}" class="btn btn--secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn--primary">
                            Simpan Pesanan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

</body>
</html>