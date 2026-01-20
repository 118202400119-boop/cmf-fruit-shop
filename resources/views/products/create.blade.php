<h1>Tambah Produk</h1>

<form method="POST" action="/products">
@csrf

<input type="text" name="name" placeholder="Nama Produk"><br><br>

<select name="category_id" required>
    <option value="">-- Pilih Kategori --</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select><br><br>

<input type="number" name="price" placeholder="Harga"><br><br>
<input type="number" name="stock" placeholder="Stok"><br><br>

<textarea name="description" placeholder="Deskripsi"></textarea><br><br>

<button type="submit">Simpan</button>
</form>