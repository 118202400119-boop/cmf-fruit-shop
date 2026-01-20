<h1>Statistik Penjualan - CMF Fruit Shop</h1>

<h2>Omset</h2>
<ul>
    <li>Harian: Rp {{ number_format($omsetHarian) }}</li>
    <li>Bulanan: Rp {{ number_format($omsetBulanan) }}</li>
    <li>Tahunan: Rp {{ number_format($omsetTahunan) }}</li>
</ul>

<h2>Produk Terlaris</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Produk</th>
        <th>Total Terjual</th>
    </tr>

    @foreach($produkTerlaris as $item)
    <tr>
        <td>{{ $item->name }}</td>
        <td>{{ $item->total_terjual }}</td>
    </tr>
    @endforeach
</table>