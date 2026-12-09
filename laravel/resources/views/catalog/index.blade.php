<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Oemah Ayam Biru</title>
</head>
<body>

    <header>
        <h1>Oemah Ayam Biru</h1>
        <nav>
            <a href="/">Beranda</a> |
            <a href="{{ route('catalog.index') }}">Produk</a>
        </nav>
    </header>

    <main>
        <h2>Katalog Produk</h2>
        <p>Temukan telur ayam kampung berkualitas dari Oemah Ayam Biru.</p>

        <form action="{{ route('catalog.index') }}" method="GET">
            <label for="category">Filter Kategori:</label>

            <select name="category" id="category">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category }}"
                        {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Terapkan</button>
            <a href="{{ route('catalog.index') }}">Reset</a>
        </form>

        <section>
            @forelse ($products as $product)
                <article>
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            width="200">
                    @endif

                    <h3>{{ $product->name }}</h3>
                    <a href="{{ route('products.show', $product->id) }}">
    Lihat Detail
</a>

                    <p>Kategori: {{ $product->category ?? '-' }}</p>

                    <p>{{ $product->description ?? 'Belum ada deskripsi.' }}</p>

                    <p>
                        Harga:
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                        / {{ $product->unit_description ?? 'unit' }}
                    </p>

                    <p>
                        Stok:
                        {{ $product->stock?->quantity ?? 0 }}
                        {{ ($product->stock?->quantity ?? 0) > 0
                            ? 'Tersedia'
                            : 'Habis' }}
                    </p>
                </article>
                <hr>
            @empty
                <p>Belum ada produk yang tersedia.</p>
            @endforelse
        </section>
    </main>

</body>
</html>
