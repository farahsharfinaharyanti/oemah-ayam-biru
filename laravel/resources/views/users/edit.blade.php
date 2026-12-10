
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>

    <h2>Edit Pengguna</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('users.update', $user->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama</label><br>
        <input type="text" name="name"
               value="{{ old('name', $user->name) }}" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
               value="{{ old('email', $user->email) }}" required>
        <br><br>

        <label>Nomor Telepon</label><br>
        <input type="text" name="phone"
               value="{{ old('phone', $user->phone) }}">
        <br><br>

        <label>Alamat</label><br>
        <textarea name="address">{{ old('address', $user->address) }}</textarea>
        <br><br>

        <label>Password Baru</label><br>
        <input type="password" name="password"
               placeholder="Kosongkan jika tidak diganti">
        <br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password" name="password_confirmation">
        <br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="customer"
                {{ $user->role === 'customer' ? 'selected' : '' }}>
                Customer
            </option>

            <option value="admin"
                {{ $user->role === 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
        <br><br>

        <button type="submit">Update</button>

    </form>

    <br>

    <a href="{{ route('users.index') }}">Kembali</a>

</body>
</html>
