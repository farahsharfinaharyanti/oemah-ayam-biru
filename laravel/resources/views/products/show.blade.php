<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk Admin - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        .review-section {
            margin-top: 25px;
        }

        .review-summary {
            margin-bottom: 20px;
            padding: 15px;
            background: #f5f8f3;
            border-radius: 8px;
        }

        .review-rating {
            color: #e5a000;
            font-size: 20px;
        }

        .review-card {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .review-card:last-child {
            border-bottom: none;
        }

        .review-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .review-date {
            color: #888;
            font-size: 13px;
        }

        .review-comment {
            margin-top: 8px;
        }

        .empty-review {
            color: #777;
            padding: 15px 0;
        }
    </style>
</head>
<body>

<div class="admin">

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

            <!-- ULASAN PRODUK -->
            <div class="panel review-section">
                <h3 class="panel__title">Ulasan Pelanggan</h3>

                <div class="review-summary">
                    <div class="review-rating">
                        ★ {{ number_format($averageRating, 1) }} / 5
                    </div>

                    <p>
                        Berdasarkan {{ $reviews->count() }} ulasan pelanggan.
                    </p>
                </div>

                @forelse ($reviews as $review)
                    <div class="review-card">

                        <div class="review-name">
                            {{ $review->user->name ?? 'Pelanggan' }}
                        </div>

                        <div class="review-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                {{ $i <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </div>

                        <div class="review-comment">
                            {{ $review->comment ?? 'Tidak ada komentar.' }}
                        </div>

                        <div class="review-date">
                            {{ $review->created_at->format('d-m-Y') }}
                        </div>

                    </div>
                @empty
                    <p class="empty-review">
                        Belum ada ulasan untuk produk ini.
                    </p>
                @endforelse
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
