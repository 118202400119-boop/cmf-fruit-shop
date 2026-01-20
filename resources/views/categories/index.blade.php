<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori</title>
</head>
<body>

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <a href="{{ route('dashboard') }}">⬅ Kembali ke Dashboard</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <hr>

    <h1>Kelola Kategori</h1>

    <a href="{{ route('categories.create') }}">+ Tambah Kategori</a>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>
                <a href="{{ route('categories.edit', $category->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>