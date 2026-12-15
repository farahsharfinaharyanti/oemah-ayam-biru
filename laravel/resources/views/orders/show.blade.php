<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan</title>
</head>
<body>
    <h1>Detail Pesanan</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p>Kode: {{ $order->order_code }}</p>
    <p>Pelanggan: {{ $order->user->name }}</p>
    <p>Alamat: {{ $order->shipping_address }}</p>
    <p>Pengiriman: {{ $order->shipping_method }}</p>
    <p>Pembayaran: {{ $order->payment_method }}</p>
    <p>Status: {{ $order->status }}</p>
    <p>No. Resi: {{ $order->tracking_number ?? '-' }}</p>
    <p>Catatan: {{ $order->notes ?? '-' }}</p>

    <h3>Produk</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <p><strong>Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>

    <a href="{{ route('orders.edit', $order->id) }}">Edit</a> |
    <a href="{{ route('orders.index') }}">Kembali</a>
</body>
</html>