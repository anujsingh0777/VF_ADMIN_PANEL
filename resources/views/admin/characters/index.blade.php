@extends('layouts.admin')

@section('content')

<h3>Create Character</h3>

<form method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="Name" class="form-control mb-2">

<select name="category_id" class="form-control mb-2">
@foreach($categories as $cat)
<option value="{{ $cat->_id }}">{{ $cat->name }}</option>
@endforeach
</select>

<textarea name="system_prompt" placeholder="System Prompt" class="form-control mb-2"></textarea>

<textarea name="greeting" placeholder="Greeting Message" class="form-control mb-2"></textarea>

<input type="file" name="avatar" class="form-control mb-2">

<button class="btn btn-success">Save</button>

</form>

<hr>

<h4>All Characters</h4>

<ul class="list-group">
@foreach($characters as $char)
<li class="list-group-item">
{{ $char->name }}
</li>
@endforeach
</ul>

@endsection