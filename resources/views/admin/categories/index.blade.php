@extends('layouts.admin')

@section('content')

<h3>Friend Categories</h3>

<form method="POST">
@csrf
<input type="text" name="name" placeholder="Category Name" class="form-control mb-2">
<button class="btn btn-primary">Add</button>
</form>

<hr>

<ul class="list-group mt-3">
@foreach($categories as $cat)
<li class="list-group-item d-flex justify-content-between">
    {{ $cat->name }}
    <form method="POST" action="{{ route('admin.categories.delete',$cat->_id) }}">
        @csrf
        <button class="btn btn-danger btn-sm">Delete</button>
    </form>
</li>
@endforeach
</ul>

@endsection