<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Stok Telur</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FBF7EE] text-[#0F294A] p-8">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">Edit Stok Telur</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stocks.update', $stock->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold mb-1">Produk Telur</label>
                <select name="product_id" class="w-full border p-2 rounded">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $stock->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Jumlah Stok</label>
                <input type="number" name="quantity" value="{{ old('quantity', $stock->quantity) }}" class="w-full border p-2 rounded">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-[#0F294A] text-white px-4 py-2 rounded text-sm">Update</button>
                <a href="{{ route('stocks.index') }}" class="bg-[#FBF7EE] border px-4 py-2 rounded text-sm">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>