<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Shop - CMF Fruit Shop</title>
</head>
<body>

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>CMF Fruit Shop</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                Logout
            </button>
        </form>
    </div>

    <hr>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Beli</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <form method="POST" action="{{ route('shop.buy') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="qty" min="1" required>
                            <button type="submit">Beli</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Produk belum tersedia</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>