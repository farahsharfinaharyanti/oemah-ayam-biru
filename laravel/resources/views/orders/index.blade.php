<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan - Oemah Ayam Biru</title>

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
                    <h1>Data Pesanan</h1>
                    <p>Kelola seluruh pesanan pelanggan.</p>
                </div>

                <a href="{{ route('orders.create') }}" class="btn btn--primary">
                    + Tambah Pesanan
                </a>
            </div>

            @if (session('success'))
                <div class="order-alert order-alert--success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="order-alert order-alert--error">
                    {{ session('error') }}
                </div>
            @endif

            <section class="panel">
                <div class="panel__title">Daftar Pesanan</div>

                <div class="table-wrap">
                    <table class="table order-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="order-code">
                                        {{ $order->order_code }}
                                    </td>

                                    <td>{{ $order->user->name }}</td>

                                    <td>
                                        {{ $order->created_at->format('d-m-Y') }}
                                    </td>

                                    <td class="order-total">
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="order-status">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="table__actions">
                                            <a href="{{ route('orders.show', $order->id) }}"
                                               class="action-btn">Detail</a>

                                            <a href="{{ route('orders.edit', $order->id) }}"
                                               class="action-btn">Edit</a>

                                            <form action="{{ route('orders.destroy', $order->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="action-btn action-btn--danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="order-empty">
                                        Belum ada pesanan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>