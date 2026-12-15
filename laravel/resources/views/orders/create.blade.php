<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Pesanan</title>
</head>
<body>
    <h1>Tambah Pesanan</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label>Pelanggan</label><br>
        <select name="user_id">
            <option value="">-- Pilih --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
        <br><br>

        <label>Produk</label><br>
        <select name="product_id">
            <option value="">-- Pilih --</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}">
                    {{ $product->name }} - Rp{{ number_format($product->price, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Jumlah</label><br>
        <input type="number" name="quantity" value="{{ old('quantity', 1) }}">
        <br><br>

        <label>Alamat Pengiriman</label><br>
        <textarea name="shipping_address">{{ old('shipping_address') }}</textarea>
        <br><br>

        <label>Metode Pengiriman</label><br>
        <select name="shipping_method">
            <option value="">-- Pilih --</option>
            <option value="Kurir Toko">Kurir Toko</option>
            <option value="JNE">JNE</option>
            <option value="Ambil di Toko">Ambil di Toko</option>
        </select>
        <br><br>

        <label>Metode Pembayaran</label><br>
        <select name="payment_method">
            <option value="">-- Pilih --</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="COD">COD</option>
        </select>
        <br><br>

        <label>Catatan</label><br>
        <textarea name="notes">{{ old('notes') }}</textarea>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('orders.index') }}">Kembali</a>
    </form>
</body>
</html>