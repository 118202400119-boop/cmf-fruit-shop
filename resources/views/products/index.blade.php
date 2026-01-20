<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
</head>
<body>

    <div style="display:flex; justify-content:space-between;">
        <a href="{{ route('dashboard') }}">⬅ Dashboard</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    </div>

    <hr>

    <h1>Kelola Produk</h1>

    <a href="{{ route('products.create') }}">+ Tambah Produk</a>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>Rp {{ number_format($product->price,0,',','.') }}</td>
            <td>{{ $product->stock }}</td>
            <td>
                <a href="{{ route('products.edit',$product->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>