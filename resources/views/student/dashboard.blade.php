@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-plmun">Student Dashboard</h2>
            <p>Welcome, {{ auth()->user()->name }}!</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger">Logout</button>
        </form>
    </div>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h5>Report a Campus Issue</h5>
                <p class="text-secondary">
                    Submit a report about a campus problem.
                </p>
                <a href="{{ route('reports.create') }}"
                   class="btn btn-plmun">
                    Submit Report
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h5>My Reports</h5>
                <p class="text-secondary">
                    Check the status of your submitted reports.
                </p>
                <a href="{{ route('reports.mine') }}"
                   class="btn btn-outline-success">
                    View My Reports
                </a>
            </div>
        </div>

    </div>

</div>

@endsection