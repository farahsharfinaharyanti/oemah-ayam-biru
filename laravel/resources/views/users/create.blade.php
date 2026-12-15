
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>

    <h2>Tambah Pengguna</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label>Nama</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Nomor Telepon</label><br>
        <input type="text" name="phone">
        <br><br>

        <label>Alamat</label><br>
        <textarea name="address"></textarea>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password"
               name="password_confirmation" required>
        <br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>

    </form>

    <br>

    <a href="{{ route('users.index') }}">Kembali</a>

</body>
</html>
