@extends('layout')

@section('content')

<h1>Data Supplier</h1>

<a href="/suppliers/create">
    Tambah Supplier
</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Nama Supplier</th>
    <th>Alamat</th>
    <th>Telepon</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>

@foreach($suppliers as $supplier)

<tr>

<td>{{ $supplier->name }}</td>
<td>{{ $supplier->address }}</td>
<td>{{ $supplier->phone }}</td>
<td>{{ $supplier->email }}</td>

<td>

<a href="/suppliers/{{ $supplier->id }}">
Detail
</a>

|

<a href="/suppliers/{{ $supplier->id }}/edit">
Edit
</a>

|

<form action="/suppliers/{{ $supplier->id }}" method="POST" style="display:inline;">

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