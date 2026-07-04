@extends('layout')

@section('content')

<h1>Edit Kategori</h1>

<form action="/categories/{{ $category->id }}" method="POST">

@csrf

@method('PUT')

<label>Nama</label><br>

<input type="text" name="name" value="{{ $category->name }}">

<br><br>

<label>Deskripsi</label><br>

<textarea name="description">{{ $category->description }}</textarea>

<br><br>

<button>Update</button>

</form>

@endsection
