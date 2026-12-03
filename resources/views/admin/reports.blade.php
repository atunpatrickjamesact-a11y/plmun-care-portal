@extends('layouts.app')

@section('title', 'Manage Reports')

@section('content')

<div class="container py-4">

    <h2 class="fw-bold text-plmun mb-4">Manage Campus Reports</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


@if($reports->count() > 0)

    @foreach($reports as $report)

        <div class="card mb-3 p-3">

            <h5>Report #{{ $report->id }}</h5>

            <a href="{{ route('reports.edit', $report->id) }}"
               class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('reports.destroy', $report->id) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this report?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">
                    Delete
                </button>

            </form>

        </div>

    @endforeach

@else

    <p>No reports found.</p>

@endif

    <div class="card shadow-sm p-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Reporter</th>
                        <th>Issue</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>{{ $report->user->name }}</td>
                            <td>{{ $report->title }}</td>
                            <td>{{ $report->location }}</td>
                            <td>{{ $report->status }}</td>
                            <td>
                                <a href="{{ route('reports.show', $report) }}"
                                   class="btn btn-sm btn-plmun">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No submitted reports.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection