
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna-admin.css') }}">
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
            <a href="{{ route('orders.index') }}">Pesanan</a>
            <a href="{{ route('stocks.index') }}">Stok</a>
            <a href="{{ route('users.index') }}" class="active">Pengguna</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Manajemen Pengguna</strong>
            <span>Oemah Ayam Biru</span>
        </header>

        <div class="admin-content">
            <div class="admin-head">
                <div>
                    <h1>Data Pengguna</h1>
                    <p>Kelola data admin dan pelanggan.</p>
                </div>

                <a href="{{ route('users.create') }}" class="btn btn--primary">
                    + Tambah Pengguna
                </a>
            </div>

            @if (session('success'))
                <div class="user-alert user-alert--success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="user-alert user-alert--error">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="panel">
                <div class="panel__title">Daftar Pengguna</div>

                <div class="table-wrap">
                    <table class="table user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td class="user-name">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        <span class="user-role">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table__actions">
                                            <a href="{{ route('users.show', $user->id) }}"
                                               class="action-btn">Detail</a>

                                            <a href="{{ route('users.edit', $user->id) }}"
                                               class="action-btn">Edit</a>

                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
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
                                    <td colspan="6" class="user-empty">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="user-pagination">
                    {{ $users->links() }}
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>