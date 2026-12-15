<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Pesanan</title>
</head>
<body>
    <h1>Data Pesanan</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <a href="{{ route('orders.create') }}">+ Tambah Pesanan</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->order_code }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                <td>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                <td>{{ $order->status }}</td>
                <td>
                    <a href="{{ route('orders.show', $order->id) }}">Detail</a> |
                    <a href="{{ route('orders.edit', $order->id) }}">Edit</a> |
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada pesanan.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>