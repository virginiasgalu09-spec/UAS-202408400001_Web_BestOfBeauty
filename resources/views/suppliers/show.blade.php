@extends('layout')

@section('content')

<h1>Edit Supplier</h1>

<form action="/suppliers/{{ $supplier->id }}" method="POST">

@csrf
@method('PUT')

<label>Nama Supplier</label><br>
<input type="text" name="name" value="{{ $supplier->name }}">

<br><br>

<label>Alamat</label><br>
<input type="text" name="address" value="{{ $supplier->address }}">

<br><br>

<label>Telepon</label><br>
<input type="text" name="phone" value="{{ $supplier->phone }}">

<br><br>

<label>Email</label><br>
<input type="email" name="email" value="{{ $supplier->email }}">

<br><br>

<button type="submit">
Update
</button>

</form>

@endsection