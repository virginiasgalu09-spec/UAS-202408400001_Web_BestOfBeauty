@extends('layout')

@section('content')

<h1>Data Kategori</h1>

<a href="/categories/create">Tambah Kategori</a>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>Nama</th>

<th>Deskripsi</th>

<th>Aksi</th>

</tr>

@foreach($categories as $category)

<tr>

<td>{{ $category->name }}</td>

<td>{{ $category->description }}</td>

<td>

<a href="/categories/{{ $category->id }}">Detail</a>

|

<a href="/categories/{{ $category->id }}/edit">Edit</a>

|

<form action="/categories/{{ $category->id }}" method="POST" style="display:inline">

@csrf

@method('DELETE')

<button>Hapus</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection