<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - CMF Fruit Shop</title>
</head>
<body>

    <!-- HEADER -->
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Dashboard Admin - CMF Fruit Shop</h1>

        <!-- LOGOUT BUTTON -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                Logout
            </button>
        </form>
    </div>

    <hr>

    <!-- FILTER TANGGAL -->
    <form method="GET" action="{{ route('dashboard') }}">
        <label>Pilih Tanggal:</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}">
        <button type="submit">Filter</button>
    </form>

    <hr>

    <!-- OMSET -->
    <h2>Omset</h2>
    <ul>
        <li>Harian: Rp {{ number_format($omsetHarian, 0, ',', '.') }}</li>
        <li>Bulanan: Rp {{ number_format($omsetBulanan, 0, ',', '.') }}</li>
        <li>Tahunan: Rp {{ number_format($omsetTahunan, 0, ',', '.') }}</li>
    </ul>

    <hr>

    <!-- PRODUK TERLARIS -->
    <h2>Produk Terlaris</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Total Terjual</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkTerlaris as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->total_terjual }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>