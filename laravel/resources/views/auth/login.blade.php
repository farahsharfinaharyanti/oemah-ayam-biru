<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Oemah Ayam Biru</title>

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
            <h1 class="auth-title">Selamat Datang!</h1>
            <p>Silakan login untuk melanjutkan belanja telur ayam kampung omega.</p>
        </section>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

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
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="auth-row">
                <label>
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn--primary">
                Login
            </button>
        </form>

        <p class="auth-foot">
            Belum punya akun?
            <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
        </p>

        <p class="auth-terms">
            <a href="/">Kembali ke Beranda</a>
        </p>
    </main>

</body>
</html>
