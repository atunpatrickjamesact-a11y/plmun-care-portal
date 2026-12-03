@extends('layouts.app')

@section('title', 'Submit an Issue')

@section('content')

<div class="container py-4">

    <h2 class="fw-bold text-plmun mb-4">Report a Campus Issue</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            Please check your inputs.
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm p-4">

        <form method="POST" action="{{ route('reports.store') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Issue Title</label>
                <input type="text" name="title"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Issue Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option>Damaged Facilities</option>
                    <option>Electrical Problem</option>
                    <option>Plumbing Problem</option>
                    <option>Cleanliness Concern</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location"
                       class="form-control" required
                       placeholder="Building, room, or campus area">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          class="form-control" rows="4"
                          required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Issue Photo</label>
                <input type="file" name="photo"
                       class="form-control" accept="image/*">
            </div>

            <button class="btn btn-plmun">
                Submit Report
            </button>

            <a href="{{ route('student.dashboard') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection