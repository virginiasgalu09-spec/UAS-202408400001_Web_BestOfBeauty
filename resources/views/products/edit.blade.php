@extends('layout')

@section('content')

<h1>Edit Produk</h1>

<form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div>
        <label>Nama Produk</label><br>
        <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" required>
    </div>

    <br>

    <div>
        <label>Kategori</label><br>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Supplier</label><br>
        <select name="supplier_id" required>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Harga</label><br>
        <input type="number" name="harga" value="{{ $product->harga }}" required>
    </div>

    <br>

    <div>
        <label>Stok</label><br>
        <input type="number" name="stok" value="{{ $product->stok }}" required>
    </div>

    <br>

    <div>
        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="4">{{ $product->deskripsi }}</textarea>
    </div>

    <br>

    <div>
        <label>Gambar Baru (Opsional)</label><br>
        <input type="file" name="gambar">
    </div>

    <br>

    <button type="submit">
        Update
    </button>

</form>

@endsection