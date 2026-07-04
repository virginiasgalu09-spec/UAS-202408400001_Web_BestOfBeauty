@extends('layout')

@section('content')

<h1>Detail Kategori</h1>

<p>Nama : {{ $category->name }}</p>

<p>Deskripsi : {{ $category->description }}</p>

<a href="/categories">Kembali</a>

@endsection
