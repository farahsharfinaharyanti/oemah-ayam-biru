<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Oemah Ayam Biru</title>
</head>
<body>
    <h2>Login Pengguna</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>
            <input type="checkbox" name="remember">
            Ingat saya
        </label>

        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>
</body>
</html>
