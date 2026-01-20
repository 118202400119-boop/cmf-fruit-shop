<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
</head>
<body>

<a href="/categories">⬅ Kembali</a>

<h1>Edit Kategori</h1>

<form method="POST" action="/categories/{{ $category->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $category->name }}"><br><br>

    <textarea name="description">{{ $category->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>