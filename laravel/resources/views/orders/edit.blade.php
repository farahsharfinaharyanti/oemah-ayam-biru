<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Pesanan</title>
</head>
<body>
    <h1>Edit Pesanan {{ $order->order_code }}</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Alamat Pengiriman</label><br>
        <textarea name="shipping_address">{{ old('shipping_address', $order->shipping_address) }}</textarea>
        <br><br>

        <label>Metode Pengiriman</label><br>
        <input type="text" name="shipping_method" value="{{ old('shipping_method', $order->shipping_method) }}">
        <br><br>

        <label>Metode Pembayaran</label><br>
        <input type="text" name="payment_method" value="{{ old('payment_method', $order->payment_method) }}">
        <br><br>

        <label>Status</label><br>
        <select name="status">
            @foreach ($statuses as $status)
                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nomor Resi</label><br>
        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}">
        <br><br>

        <label>Catatan</label><br>
        <textarea name="notes">{{ old('notes', $order->notes) }}</textarea>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('orders.show', $order->id) }}">Kembali</a>
    </form>
</body>
</html>