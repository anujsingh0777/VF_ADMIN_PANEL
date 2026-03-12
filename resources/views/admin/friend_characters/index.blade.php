@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Friend characters</h3>
    <a href="{{ route('friend-characters.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Friend Character
    </a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Unique Id</th>
            <th>Category</th>
            <th>Name</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
           <td>{{ hexdec(substr((string)$admin->_id, -6)) }}</td>
            <td>{{ $admin->category->name ?? 'N/A' }}</td>
            <td>{{ $admin->name }}</td>
            <td>
                @if(strtolower($admin->is_active) == 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
            <td>
                <a href="{{ route('friend-characters.toggle',$admin->id) }}" 
                   class="btn btn-warning btn-sm">Toggle</a>
                <a href="{{ route('friend-characters.edit',$admin->id) }}" 
                   class="btn btn-sm btn-warning">Edit</a>
                <form method="POST"
                      action="{{ route('friend-characters.destroy', $admin->id) }}"
                      style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection