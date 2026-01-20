<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>

    <div style="display:flex; justify-content:space-between;">
        <h1>Admin Dashboard</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    </div>

    <hr>

    <h2>Menu Admin</h2>
    <ul>
        <li><a href="{{ route('categories.index') }}">Kelola Kategori</a></li>
        <li><a href="{{ route('products.index') }}">Kelola Produk</a></li>
        <li><a href="{{ route('dashboard.omset') }}">Omset & Statistik</a></li>
    </ul>

</body>
</html>