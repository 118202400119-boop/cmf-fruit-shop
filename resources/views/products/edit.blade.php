<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<a href="/products">⬅ Kembali</a>

<h1>Edit Produk</h1>

<form method="POST" action="/products/{{ $product->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $product->name }}"><br><br>

    <select name="category_id">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select><br><br>

    <input type="number" name="price" value="{{ $product->price }}"><br><br>
    <input type="number" name="stock" value="{{ $product->stock }}"><br><br>

    <textarea name="description">{{ $product->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>