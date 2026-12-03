@extends('layouts.app')

@section('title', 'Register | PLMun Care Portal')

@section('content')

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow-sm p-4" style="max-width: 450px; width: 100%;">

        <h3 class="text-plmun fw-bold text-center">
            Create Student Account
        </h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name"
                    class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email"
                    class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control" required>
            </div>

            <button class="btn btn-plmun w-100">
                Register
            </button>
        </form>

        <p class="text-center mt-3">
            Already registered?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</div>

@endsection