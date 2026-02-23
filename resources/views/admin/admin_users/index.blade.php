@extends('layouts.admin')

@section('content')




<div class="d-flex justify-content-between align-items-center mb-3">

    <h3 class="mb-0">Admin Users</h3>

    <a href="{{ route('admin.admin_users.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Admin User
    </a>

</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
             <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
            <td>{{ $admin->name }}</td>
            <td>{{ $admin->username }}</td>
            <td>{{ $admin->email }}</td>
            <td>
                @if($admin->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.admin_users.toggle',$admin->_id) }}" 
                   class="btn btn-warning btn-sm">Toggle</a>
                 <a href="{{ route('admin.admin_user.edit',$admin->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    Edit
                </a>
                <a href="{{ route('admin.users.delete',$admin->_id) }}" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection