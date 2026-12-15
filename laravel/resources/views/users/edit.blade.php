
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - Oemah Ayam Biru</title>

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
                    <h1>Edit Pengguna</h1>
                    <p>Perbarui informasi {{ $user->name }}.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="user-alert user-alert--error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="panel user-form-panel">
                <div class="panel__title">Formulir Edit Pengguna</div>

                <form action="{{ route('users.update', $user->id) }}"
                      method="POST" class="user-form">
                    @csrf
                    @method('PUT')

                    <div class="user-form-grid">
                        <div class="user-field">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="user-field">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="user-field">
                            <label for="phone">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone"
                                   value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div class="user-field">
                            <label for="role">Role Pengguna</label>
                            <select name="role" id="role" required>
                                <option value="customer"
                                    {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>
                                    Customer
                                </option>

                                <option value="admin"
                                    {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                            </select>
                        </div>

                        <div class="user-field user-field--full">
                            <label for="address">Alamat</label>
                            <textarea name="address" id="address" rows="3">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="user-field">
                            <label for="password">Password Baru</label>
                            <input type="password" name="password" id="password"
                                   placeholder="Kosongkan jika tidak diganti">
                        </div>

                        <div class="user-field">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   id="password_confirmation">
                        </div>
                    </div>

                    <div class="user-form-actions">
                        <a href="{{ route('users.index') }}" class="btn btn--secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn--primary">
                            Update Pengguna
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

</body>
</html>