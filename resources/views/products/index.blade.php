@extends('layout')

@section('content')

<h1>✨ BestOfBeauty Product</h1>

<a href="/products/create">
    Tambah Produk
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Gambar</th>
    <th>Nama Produk</th>
    <th>Kategori</th>
    <th>Supplier</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

@foreach($products as $p)

<tr>

<td>
    <img src="{{ asset('storage/'.$p->gambar) }}" width="80">
</td>

<td>{{ $p->nama_produk }}</td>

<td>{{ $p->category->name ?? '-' }}</td>

<td>{{ $p->supplier->name ?? '-' }}</td>

<td>Rp {{ number_format($p->harga,0,',','.') }}</td>

<td>{{ $p->stok }}</td>

<td>

<a href="/products/{{ $p->id }}">Detail</a>

|

<a href="/products/{{ $p->id }}/edit">Edit</a>

|

<form action="/products/{{ $p->id }}"
      method="POST"
      style="display:inline;"
      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

    @csrf
    @method('DELETE')

    <button type="submit">
        Hapus
    </button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection