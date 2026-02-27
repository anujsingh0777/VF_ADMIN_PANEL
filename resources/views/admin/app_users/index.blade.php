@extends('layouts.admin')

@section('content')




<div class="d-flex justify-content-between align-items-center mb-3">

    <h3 class="mb-0">App Users</h3>

    <a href="{{ route('app-users.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add App User
    </a>

</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Phone Number</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
            <td>{{ $admin->phone }}</td>
            <td>
                @if($admin->is_logged_in)
                    <span class="badge bg-success">Logged In</span>
                @else
                    <span class="badge bg-danger">Logged Out</span>
                @endif
            </td>
            <td>
                <a href="{{ route('app-users.toggle',$admin->_id) }}" 
                   class="btn btn-warning btn-sm">Toggle</a>
                 <a href="{{ route('app-users.edit',$admin->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    Edit
                </a>
                <a href="{{ route('app-users.destroy',$admin->_id) }}" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection