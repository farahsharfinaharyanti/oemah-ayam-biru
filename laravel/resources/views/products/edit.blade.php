<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Oemah Ayam Biru</title>
</head>
<body>
    <h1>Edit Produk Oemah Ayam Biru</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Produk</label><br>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>
        <br><br>

        <label>Kategori</label><br>
        <input type="text" name="category"
               value="{{ old('category', $product->category) }}">
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>
        <br><br>

        <label>Keterangan Satuan</label><br>
        <input type="text" name="unit_description"
               value="{{ old('unit_description', $product->unit_description) }}">
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="price"
               value="{{ old('price', $product->price) }}"
               min="0" step="0.01" required>
        <br><br>

        <label>Foto Produk</label><br>
        <input type="file" name="image" accept="image/*">
        <br>

        @if ($product->image)
            <p>Foto saat ini:</p>
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="Foto {{ $product->name }}" width="150">
        @endif

        <br><br>

        <input type="hidden" name="is_active" value="0">
        <label>
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
            Produk Aktif
        </label>

        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('products.index') }}">Kembali</a>
    </form>
</body>
</html>
