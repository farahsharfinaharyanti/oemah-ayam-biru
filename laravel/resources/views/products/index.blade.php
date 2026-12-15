<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-oemah.png') }}"
            alt="Logo Oemah Ayam Biru"
            class="brand__logo">
            <div>
                <div class="brand__name">Oemah Ayam Biru</div>
                <div class="brand__tag">Admin Panel</div>
            </div>
        </div>

        <nav class="admin-menu">
            <a href="{{ route('home') }}">🏠 Beranda Website</a>
            <a href="{{ route('products.index') }}" class="active">📦 Kelola Produk</a>
            <a href="{{ route('stocks.index') }}">🥚 Kelola Stok</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <header class="admin-topbar">
            <strong>Admin / Produk</strong>
            <span>Kelola Produk</span>
        </header>

        <section class="admin-content">

            <div class="admin-head">
                <div>
                    <h1 class="page-title">Kelola Produk</h1>
                    <p class="page-subtitle">Atur data produk telur Oemah Ayam Biru.</p>
                </div>

                <a href="{{ route('products.create') }}" class="btn btn--primary">
                    + Tambah Produk
                </a>
            </div>

            @if (session('success'))
                <div class="badge badge--success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="badge badge--danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="panel">
                    <div class="badge badge--danger">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="panel">
                <div class="toolbar">
                    <div>
                        <h3 class="panel__title">Daftar Produk</h3>
                        <span class="text-muted">
                            Total data: {{ $products->total() }} produk
                        </span>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $products->firstItem() + $loop->index }}</td>

                                    <td>
                                        <div class="table__product">
                                            <div class="table__thumb">🥚</div>
                                            <div>
                                                <div class="table__name">
                                                    {{ $product->name }}
                                                </div>
                                                <div class="table__sku">
                                                    Produk #{{ $product->id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $product->category ?? '-' }}</td>

                                    <td>
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge badge--success">Aktif</span>
                                        @else
                                            <span class="badge badge--danger">Tidak Aktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="table__actions">
                                            <a href="{{ route('products.show', $product->id) }}"
                                               class="action-btn"
                                               title="Detail">👁</a>

                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="action-btn"
                                               title="Edit">✏️</a>

                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="action-btn action-btn--danger"
                                                        title="Hapus">🗑</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 20px;">
                    {{ $products->links() }}
                </div>
            </div>

        </section>
    </main>
</div>

</body>
</html>
