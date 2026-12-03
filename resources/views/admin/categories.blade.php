@extends('layouts.admin')
@section('title','Categories')
@section('content')
<section class="section"><h1>Categories</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" class="form-card">@csrf
<label>Name (English)<input name="name" required></label><label>Name (বাংলা)<input name="name_bn"></label>
<button class="btn btn-primary" type="submit">Add Category</button></form>
<table class="table"><thead><tr><th>Category</th><th>বাংলা</th><th>Products</th></tr></thead><tbody>
@foreach($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->name_bn }}</td><td>{{ $c->products_count }}</td></tr>@endforeach
</tbody></table></section>
@endsection
