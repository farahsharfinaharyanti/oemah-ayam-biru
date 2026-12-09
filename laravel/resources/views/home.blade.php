<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oemah Ayam Biru</title>
</head>
<body>

    <header>
        <h1>Oemah Ayam Biru</h1>
        <nav>
            <a href="/">Beranda</a> |
            <a href="{{ route('catalog.index') }}">Produk</a>
        </nav>
    </header>

    <main>
        <h2>Selamat Datang di Oemah Ayam Biru</h2>

        <p>
            Menyediakan telur ayam kampung berkualitas
            untuk memenuhi kebutuhan keluarga Anda.
        </p>

        <a href="{{ route('catalog.index') }}">
            Lihat Katalog Produk
        </a>
    </main>

</body>
</html>
