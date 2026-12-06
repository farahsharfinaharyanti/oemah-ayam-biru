<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Oemah Ayam Biru</title>
</head>
<body>

    <h1>Detail Produk</h1>

    @if ($product->image)
        <img
            src="{{ asset('storage/' . $product->image) }}"
            alt="{{ $product->name }}"
            width="250">
    @endif

    <h2>{{ $product->name }}</h2>

    <p>Kategori: {{ $product->category ?? '-' }}</p>

    <p>{{ $product->description ?? 'Belum ada deskripsi.' }}</p>

    <p>
        Harga: Rp{{ number_format($product->price, 0, ',', '.') }}
        / {{ $product->unit_description ?? 'unit' }}
    </p>

    <p>
        Stok: {{ $product->stock?->quantity ?? 0 }}
    </p>

    <a href="{{ route('catalog.index') }}">Kembali ke Katalog</a>

</body>
</html>