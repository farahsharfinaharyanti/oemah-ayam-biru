<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna | Admin Omah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna-admin.css') }}">
</head>
<body>

<div class="admin">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <h2>Omah Ayam Biru</h2>
            <p>Admin Panel</p>
        </div>

        <nav class="admin-menu">
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('orders.index') }}">Pesanan</a>
            <a href="{{ route('stocks.index') }}">Stok Telur</a>
            <a href="{{ route('users.index') }}" class="active">Pengguna</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <h2>Detail Pengguna</h2>
        </header>

        <section class="admin-content">

            <div class="admin-head">
                <div>
                    <h1>Informasi Pengguna</h1>
                    <p>Detail informasi akun pengguna Omah Ayam Biru.</p>
                </div>
            </div>

            <div class="panel user-detail-panel">

                <div class="user-detail-grid">

                    <div class="user-detail-item">
                        <span>ID Pengguna</span>
                        <strong>{{ $user->id }}</strong>
                    </div>

                    <div class="user-detail-item">
                        <span>Nama Lengkap</span>
                        <strong>{{ $user->name }}</strong>
                    </div>

                    <div class="user-detail-item">
                        <span>Email</span>
                        <strong>{{ $user->email }}</strong>
                    </div>

                    <div class="user-detail-item">
                        <span>Nomor Telepon</span>
                        <strong>{{ $user->phone ?: '-' }}</strong>
                    </div>

                    <div class="user-detail-item user-detail-item--full">
                        <span>Alamat</span>
                        <strong>{{ $user->address ?: '-' }}</strong>
                    </div>

                    <div class="user-detail-item">
                        <span>Role</span>
                        <strong class="user-role">{{ ucfirst($user->role) }}</strong>
                    </div>

                </div>

                <div class="user-form-actions">
                    <a href="{{ route('users.index') }}" class="btn-secondary">
                        Kembali
                    </a>

                    <a href="{{ route('users.edit', $user->id) }}" class="btn-primary">
                        Edit Pengguna
                    </a>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>