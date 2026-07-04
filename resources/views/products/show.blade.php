@extends('layout')

@section('content')

<h1>Detail Produk</h1>

<img src="{{ asset('storage/'.$product->gambar) }}" width="250">

<br><br>

<p><b>Nama Produk :</b> {{ $product->nama_produk }}</p>

<p><b>Kategori :</b> {{ $product->category->name ?? '-' }}</p>

<p><b>Supplier :</b> {{ $product->supplier->name ?? '-' }}</p>

<p><b>Harga :</b> Rp {{ number_format($product->harga,0,',','.') }}</p>

<p><b>Stok :</b> {{ $product->stok }}</p>

<p><b>Deskripsi :</b> {{ $product->deskripsi }}</p>

<br>

<a href="/products">Kembali</a>

@endsection