<form method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="name" class="form-control" placeholder="Character Name">

<select name="category_id" class="form-control">
@foreach($categories as $cat)
<option value="{{ $cat->_id }}">{{ $cat->name }}</option>
@endforeach
</select>

<textarea name="system_prompt" class="form-control"></textarea>

<textarea name="greeting" class="form-control"></textarea>

<input type="file" name="avatar">

<button class="btn btn-primary">Create</button>
</form>