<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>

<a href="/categories">⬅ Kembali ke Kelola Kategori</a>

<h1>Tambah Kategori</h1>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/categories">
    @csrf

    <label>Nama Kategori</label><br>
    <input type="text" name="name"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>