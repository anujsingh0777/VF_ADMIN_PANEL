@extends('layouts.admin')

@section('content')

<div class="container-fluid">
 @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <!-- Top Header -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('forms.create') }}" class="btn btn-primary">
            + Add Form
        </a>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th width="15%">Status</th>
                        <th width="15%">Total Fields</th>
                        <th width="25%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($forms as $key => $form)
                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>{{ $form->title }}</td>
                            <td>{{ $form->category }}</td>

                            <td>
                                @if($form->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                {{ count($form->schema ?? []) }}
                            </td>

                            <td>
                                <a href="{{ route('forms.edit',$form->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('forms.toggle',$form->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm btn-info">
                                        Toggle
                                    </button>
                                </form>

                                <form action="{{ route('forms.destroy',$form->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this form?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No Forms Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection