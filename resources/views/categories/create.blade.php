@extends('layout')

@section('content')

<h1>Tambah Kategori</h1>

<form action="/categories" method="POST">

    @csrf

    <label>Nama Kategori</label><br>
    <input type="text" name="name">

    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"></textarea>

    <br><br>

    <button>Simpan</button>

</form>

@endsection