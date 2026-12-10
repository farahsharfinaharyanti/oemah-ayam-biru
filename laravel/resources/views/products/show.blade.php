<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk Admin - Oemah Ayam Biru</title>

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
            <span>Detail Produk</span>
        </header>

        <section class="admin-content">

            <div class="admin-head">
                <div>
                    <h1 class="page-title">Detail Produk</h1>
                    <p class="page-subtitle">
                        Informasi lengkap produk Oemah Ayam Biru.
                    </p>
                </div>

                <a href="{{ route('products.edit', $product->id) }}"
                   class="btn btn--primary">
                    ✏️ Edit Produk
                </a>
            </div>

            <div class="admin-detail">

                <!-- FOTO PRODUK -->
                <div class="panel">
                    <h3 class="panel__title">Foto Produk</h3>

                    <div class="admin-detail__img">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}">
                        @else
                            <span style="font-size:100px;">🥚</span>
                        @endif
                    </div>
                </div>

                <!-- INFORMASI PRODUK -->
                <div class="panel">
                    <h3 class="panel__title">Informasi Produk</h3>

                    <dl class="meta-list">
                        <dt>ID Produk</dt>
                        <dd>#{{ $product->id }}</dd>

                        <dt>Nama Produk</dt>
                        <dd>{{ $product->name }}</dd>

                        <dt>Kategori</dt>
                        <dd>{{ $product->category ?? '-' }}</dd>

                        <dt>Harga</dt>
                        <dd>Rp{{ number_format($product->price, 0, ',', '.') }}</dd>

                        <dt>Satuan</dt>
                        <dd>{{ $product->unit_description ?? 'unit' }}</dd>

                        <dt>Deskripsi</dt>
                        <dd>{{ $product->description ?? 'Belum ada deskripsi.' }}</dd>

                        <dt>Status Produk</dt>
                        <dd>
                            @if ($product->is_active)
                                <span class="badge badge--success">Aktif</span>
                            @else
                                <span class="badge badge--danger">Tidak Aktif</span>
                            @endif
                        </dd>

                        <dt>Jumlah Stok</dt>
                        <dd>{{ $product->stock?->quantity ?? 0 }}</dd>

                        <dt>Ketersediaan</dt>
                        <dd>
                            {{ ($product->stock?->quantity ?? 0) > 0 ? 'Tersedia' : 'Habis' }}
                        </dd>
                    </dl>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('products.index') }}"
                   class="btn btn--outline">
                    ← Kembali ke Daftar Produk
                </a>

                <a href="{{ route('products.edit', $product->id) }}"
                   class="btn btn--primary">
                    Edit Produk
                </a>
            </div>

        </section>
    </main>
</div>

</body>
</html>
