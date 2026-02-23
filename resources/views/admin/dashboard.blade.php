@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Dashboard Overview</h2>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="bi bi-people-fill fs-1 text-primary"></i>
            <h5 class="mt-3">Total Users</h5>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="bi bi-robot fs-1 text-success"></i>
            <h5 class="mt-3">Total Friends</h5>
            <h2>{{ $totalFriends }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="bi bi-tags-fill fs-1 text-warning"></i>
            <h5 class="mt-3">Total Categories</h5>
            <h2>{{ $totalCategories }}</h2>
        </div>
    </div>

</div>

@endsection