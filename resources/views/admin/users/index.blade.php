@extends('layouts.admin')

@section('content')

<h3>User Management</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @if($user->is_blocked)
                    <span class="badge bg-danger">Blocked</span>
                @else
                    <span class="badge bg-success">Active</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.users.toggle', $user->_id) }}"
                   class="btn btn-sm btn-warning">
                   Toggle
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection