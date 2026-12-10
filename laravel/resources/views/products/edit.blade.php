<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Oemah Ayam Biru</title>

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
            <span>Edit Produk</span>
        </header>

        <section class="admin-content">

            <div class="admin-head">
                <div>
                    <h1 class="page-title">Edit Produk</h1>
                    <p class="page-subtitle">
                        Perbarui informasi produk Oemah Ayam Biru.
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="panel">
                    <div class="badge badge--danger">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <!-- INFORMASI PRODUK -->
                    <div class="panel">
                        <h3 class="panel__title">Informasi Produk</h3>

                        <div class="field">
                            <label>Nama Produk</label>
                            <input type="text"
                                   name="name"
                                   class="input"
                                   value="{{ old('name', $product->name) }}"
                                   required>
                        </div>

                        <div class="field">
                            <label>Kategori</label>
                            <input type="text"
                                   name="category"
                                   class="input"
                                   value="{{ old('category', $product->category) }}">
                        </div>

                        <div class="field">
                            <label>Deskripsi</label>
                            <textarea name="description"
                                      class="textarea"
                                      rows="5">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label>Keterangan Satuan</label>
                                <input type="text"
                                       name="unit_description"
                                       class="input"
                                       value="{{ old('unit_description', $product->unit_description) }}">
                            </div>

                            <div class="field">
                                <label>Harga Produk (Rp)</label>
                                <input type="number"
                                       name="price"
                                       class="input"
                                       value="{{ old('price', $product->price) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- FOTO DAN STATUS -->
                    <div>
                        <div class="panel">
                            <h3 class="panel__title">Foto Produk</h3>

                            <label class="upload">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="Foto {{ $product->name }}">
                                    <strong>Foto Saat Ini</strong>
                                @else
                                    <span style="font-size:32px;">📷</span>
                                    <strong>Belum Ada Foto</strong>
                                @endif

                                <span>Pilih foto baru jika ingin mengganti</span>

                                <input type="file"
                                       name="image"
                                       accept="image/*">
                            </label>
                        </div>

                        <div class="panel">
                            <h3 class="panel__title">Status Produk</h3>

                            <div class="switch">
                                <span>Produk Aktif</span>

                                <input type="hidden" name="is_active" value="0">

                                <input type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            </div>

                            <p class="page-subtitle">
                                Produk aktif dapat ditampilkan kepada pelanggan.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- TOMBOL -->
                <div class="form-actions">
                    <a href="{{ route('products.index') }}"
                       class="btn btn--outline">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn--primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>
    </main>
</div>

</body>
</html>
