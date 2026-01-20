<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Dashboard Admin – CMF Fruit Shop</h1>

<ul>
    <li><a href="/products">Kelola Produk</a></li>
    <li><a href="/categories">Kelola Kategori</a></li>
    <li><a href="/dashboard/omset">Omset & Statistik</a></li>
</ul>

<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>