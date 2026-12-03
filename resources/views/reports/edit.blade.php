
@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Edit Report</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.reports.update', $report->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title"
                   class="form-control"
                   value="{{ old('title', $report->title) }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location"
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
            <label>Report Status</label>
            <select name="status" class="form-select" required>
                @foreach ([
                    'Pending',
                    'Under Review',
                    'In Progress',
                    'Approved',
                    'Resolved',
                    'Closed'
                ] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $report->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Admin Notes</label>
            <textarea name="admin_notes"
                      class="form-control">{{ old('admin_notes', $report->admin_notes) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Proof of Repair (Optional)</label>
            <input type="file"
                   name="proof_photo"
                   class="form-control"
                   accept="image/*">
        </div>

        @if ($report->proof_photo)
            <div class="mb-3">
                <label>Current Proof of Repair</label><br>
                <img src="{{ asset('storage/' . $report->proof_photo) }}"
                     alt="Proof of Repair"
                     style="max-width: 200px;">
            </div>
        @endif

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
