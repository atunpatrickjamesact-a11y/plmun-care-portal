@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-plmun">Admin Dashboard</h2>
            <p>Welcome, {{ auth()->user()->name }}!</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    <div class="card shadow-sm p-4">
        <h5>Campus Issue Reports</h5>
        <p class="text-secondary">
            Review and manage submitted campus issues.
        </p>

        <a href="{{ route('admin.reports') }}"
           class="btn btn-plmun">
            Manage Reports
        </a>
    </div>

</div>

@endsection