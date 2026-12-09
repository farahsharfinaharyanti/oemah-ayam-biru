<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stok Telur - Omah Ayam Biru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FBF7EE] text-[#0F294A] p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">Data Stok Telur - Omah Ayam Biru</h1>
            <a href="{{ route('stocks.create') }}" class="bg-[#0F294A] text-white px-4 py-2 rounded-lg text-sm">
                + Tambah Stok
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-[#FBF7EE] border-l-4 border-[#0F294A] text-sm">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border text-sm text-left">
            <thead class="bg-[#0F294A] text-white">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Nama Produk</th>
                    <th class="p-3">Jumlah Stok</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stocks as $stock)
                    <tr class="border-b">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $stock->product->name ?? '-' }}</td>
                        <td class="p-3">{{ $stock->quantity }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('stocks.edit', $stock->id) }}" class="bg-[#0F294A] text-white px-3 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">Belum ada data stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>