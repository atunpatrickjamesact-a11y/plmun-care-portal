@extends('layouts.app')

@section('title', 'Report Details')

@section('content')

<div class="container py-4">

    <a href="{{ auth()->user()->role === 'admin'
        ? route('admin.reports')
        : route('reports.mine') }}"
       class="btn btn-outline-secondary mb-3">
        Back
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm p-4">

        <h3 class="text-plmun fw-bold">{{ $report->title }}</h3>

        <p><strong>Reporter:</strong> {{ $report->user->name }}</p>
        <p><strong>Category:</strong> {{ $report->category }}</p>
        <p><strong>Location:</strong> {{ $report->location }}</p>
        <p><strong>Description:</strong> {{ $report->description }}</p>
        <p><strong>Status:</strong> {{ $report->status }}</p>

        @if ($report->photo)
            <p><strong>Reported Issue Photo:</strong></p>
            <img src="{{ asset('storage/'.$report->photo) }}"
                 class="img-fluid rounded mb-3"
                 style="max-width:400px" alt="Reported issue">
        @endif

        @if ($report->admin_notes)
            <p><strong>Admin Notes:</strong> {{ $report->admin_notes }}</p>
        @endif

        @if ($report->proof_photo)
            <p><strong>Proof of Repair:</strong></p>
            <img src="{{ asset('storage/'.$report->proof_photo) }}"
                 class="img-fluid rounded mb-3"
                 style="max-width:400px" alt="Proof of repair">
        @endif

        @if (auth()->user()->role === 'admin')

            <hr>

            <h5 class="fw-bold">Update Report</h5>

            <form method="POST"
                  action="{{ route('admin.reports.update', $report) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Report Status</label>

                    <select name="status" class="form-select" required>
                        @foreach (['Pending','Under Review','In Progress','Resolved','Closed'] as $status)
                            <option value="{{ $status }}"
                                @selected($report->status === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Admin Notes</label>
                    <textarea name="admin_notes"
                              class="form-control">{{ $report->admin_notes }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proof of Repair</label>
                    <input type="file" name="proof_photo"
                           class="form-control" accept="image/*">
                </div>

                <button class="btn btn-plmun">Save Changes</button>

            </form>

        @endif

    </div>

</div>

@endsection