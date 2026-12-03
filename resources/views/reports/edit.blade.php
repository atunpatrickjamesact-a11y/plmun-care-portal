
@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Edit Report</h2>

    <form action="{{ route('admin.reports.update', $report->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $report->title) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text"
                   name="location"
                   class="form-control"
                   value="{{ old('location', $report->location) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"
                      required>{{ old('description', $report->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>New Photo (Optional)</label>
            <input type="file"
                   name="photo"
                   class="form-control"
                   accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">
            Save Changes
        </button>

        <a href="{{ route('admin.reports') }}"
           class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>

@endsection
