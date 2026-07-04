@extends('layout')

@section('content')

<h1>Tambah Supplier</h1>

<form action="/suppliers" method="POST">

    @csrf

    <label>Nama Supplier</label><br>
    <input type="text" name="name">

    <br><br>

    <label>Alamat</label><br>
    <input type="text" name="address">

    <br><br>

    <label>Telepon</label><br>
    <input type="text" name="phone">

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

@endsection