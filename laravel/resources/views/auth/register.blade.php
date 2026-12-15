<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Oemah Ayam Biru</title>
</head>
<body>
    <h2>Daftar Akun</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Nomor Telepon</label>
        <input type="text" name="phone">

        <label>Alamat</label>
        <textarea name="address"></textarea>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password</label>
        <input type="password"
               name="password_confirmation" required>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </p>
</body>
</html>
