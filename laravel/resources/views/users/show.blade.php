<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengguna</title>
</head>
<body>

    <h2>Detail Pengguna</h2>

    <p>ID: {{ $user->id }}</p>

    <p>Nama: {{ $user->name }}</p>

    <p>Email: {{ $user->email }}</p>

    <p>Telepon: {{ $user->phone }}</p>

    <p>Alamat: {{ $user->address }}</p>

    <p>Role: {{ $user->role }}</p>

    <br>

    <a href="{{ route('users.index') }}">
        Kembali
    </a>

</body>
</html>
