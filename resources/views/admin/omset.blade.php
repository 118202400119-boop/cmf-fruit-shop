<!DOCTYPE html>
<html>
<head>
    <title>Omset & Statistik</title>
</head>
<body>

<a href="{{ route('dashboard') }}">⬅ Kembali ke Dashboard</a>

<h1>Omset & Statistik Penjualan</h1>

<form method="GET" action="{{ route('dashboard.omset') }}">
    <label>Pilih Tanggal</label>
    <input type="date" name="tanggal" value="{{ $tanggal }}">
    <button type="submit">Filter</button>
</form>

<hr>

<h2>Omset</h2>
<ul>
    <li>Harian: Rp {{ number_format($omsetHarian) }}</li>
    <li>Bulanan: Rp {{ number_format($omsetBulanan) }}</li>
    <li>Tahunan: Rp {{ number_format($omsetTahunan) }}</li>
</ul>

<hr>

<h2>Produk Terlaris</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Nama Produk</th>
        <th>Total Terjual</th>
    </tr>
    @foreach($produkTerlaris as $p)
    <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->total_terjual }}</td>
    </tr>
    @endforeach
</table>

<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>