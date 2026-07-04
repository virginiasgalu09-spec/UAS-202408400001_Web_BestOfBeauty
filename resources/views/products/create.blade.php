@extends('layout')

@section('content')

<h1>Tambah Produk</h1>

<form action="/products" method="POST" enctype="multipart/form-data">

    @csrf

    <div>
        <label>Nama Produk</label><br>
        <input type="text" name="nama_produk" required>
    </div>

    <br>

    <div>
        <label>Kategori</label><br>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Supplier</label><br>
        <select name="supplier_id" required>
            <option value="">-- Pilih Supplier --</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Harga</label><br>
        <input type="number" name="harga" required>
    </div>

    <br>

    <div>
        <label>Stok</label><br>
        <input type="number" name="stok" required>
    </div>

    <br>

    <div>
        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="4"></textarea>
    </div>

    <br>

    <div>
        <label>Gambar</label><br>
        <input type="file" name="gambar" required>
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>

</form>

@endsection