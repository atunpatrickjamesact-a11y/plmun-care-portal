@extends('layouts.app')

@section('title', 'Login | PLMun Care Portal')

@section('content')

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow-sm p-4" style="max-width: 450px; width: 100%;">

        <div class="text-center mb-4">
            <h3 class="text-plmun fw-bold">PLMun Care Portal</h3>
            <p class="text-secondary">A Smart Way to Report Campus Issues</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control" required>
            </div>

            <button class="btn btn-plmun w-100">
                Login
            </button>
        </form>

        <p class="text-center mt-3 mb-0">
            No account?
            <a href="{{ route('register') }}">Register here</a>
        </p>

    </div>

</div>

@endsection