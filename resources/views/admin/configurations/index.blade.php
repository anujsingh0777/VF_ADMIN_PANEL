@extends('layouts.admin')

@section('content')




<div class="d-flex justify-content-between align-items-center mb-3">

    <h3 class="mb-0">Configurations</h3>

    <a href="{{ route('configurations.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Add Configuration
    </a>

</div>

<table class="table table-bordered">
    <thead>
        <tr>
             <th>Key</th>
             <th>Value</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        @php
        $firstKey = array_key_first($admin->toArray());
        @endphp

        <tr>
             <td>{{ $firstKey }}</td>
            <td>{{ $admin[$firstKey] }}</td>
            <td>
                @if(strtolower($admin->is_active) == 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
            <td>
                <a href="{{ route('configurations.toggle',$admin->_id) }}" 
                   class="btn btn-warning btn-sm">Toggle</a>
                 <a href="{{ route('configurations.edit',$admin->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    Edit
                </a>
                <form method="POST"
      action="{{ route('configurations.destroy', $admin->_id ?? $admin->id) }}"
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