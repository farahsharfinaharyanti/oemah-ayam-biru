<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Oemah Ayam Biru</title>

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

    <main class="auth">
        <div class="auth-header">
            <a href="/" class="brand">
                <img src="{{ asset('images/logo-oemah.png') }}"
                     alt="Logo Oemah Ayam Biru"
                     class="brand__logo">
                <span>
                    <span class="brand__name">Oemah Ayam Biru</span>
                    <span class="brand__tag">Telur Ayam Kampung Omega</span>
                </span>
            </a>
        </div>

        <section class="auth-hero">
            <h1 class="auth-title">Buat Akun Baru</h1>
            <p>Daftar sekarang untuk mulai berbelanja telur ayam kampung omega.</p>
        </section>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="field">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="input"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="input"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="field">
                <label for="phone">Nomor Telepon</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="input"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor telepon"
                >
            </div>

            <div class="field">
                <label for="address">Alamat</label>
                <textarea
                    id="address"
                    name="address"
                    class="textarea"
                    placeholder="Masukkan alamat lengkap"
                >{{ old('address') }}</textarea>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input"
                    placeholder="Buat password"
                    required
                >
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="input"
                    placeholder="Masukkan ulang password"
                    required
                >
            </div>

            <button type="submit" class="btn btn--primary">
                Daftar Sekarang
            </button>
        </form>

        <p class="auth-foot">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="auth-link">Login di sini</a>
        </p>

        <p class="auth-terms">
            <a href="/">Kembali ke Beranda</a>
        </p>
    </main>

</body>
</html>
