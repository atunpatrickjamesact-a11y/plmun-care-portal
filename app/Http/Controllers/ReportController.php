<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('reports', 'public');
        }

        $data['user_id'] = auth()->id();
        $data['status'] = 'Pending';

        Report::create($data);

        return redirect()->route('reports.mine')
            ->with('success', 'Your report has been submitted.');
    }

    public function mine()
    {
        $reports = Report::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('reports.mine', compact('reports'));
    }

    public function index()
    {
        $reports = Report::with('user')
            ->latest()
            ->get();

        return view('admin.reports', compact('reports'));
    }

    public function show(Report $report)
{
    abort_unless(
        auth()->user()->role === 'admin'
        || $report->user_id === auth()->id(),
        403
    );

    return view('reports.show', compact('report'));
}



public function edit(Report $report)
{
    $isAdmin = auth()->user()->role === 'admin';

    abort_unless(
        $isAdmin ||
        (
            (int) $report->user_id === (int) auth()->id()
            && $report->status === 'Pending'
        ),
        403
    );

    return view('reports.edit', compact('report'));
}



public function destroy(Report $report)
{
    $isAdmin = auth()->user()->role === 'admin';

    abort_unless(
        $isAdmin ||
        (
            (int) $report->user_id === (int) auth()->id()
            && $report->status === 'Pending'
        ),
        403
    );

    $report->delete();

    if ($isAdmin) {
        return redirect()
            ->route('admin.reports')
            ->with('success', 'Report deleted successfully.');
    }

    return redirect()
        ->route('reports.mine')
        ->with('success', 'Report deleted successfully.');
}



    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,Under Review,In Progress,Resolved,Closed',
            'admin_notes' => 'nullable|string',
            'proof_photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('proof_photo')) {
            if ($report->proof_photo) {
                Storage::disk('public')->delete($report->proof_photo);
            }

            $data['proof_photo'] = $request->file('proof_photo')
                ->store('proofs', 'public');
        }

        $report->update($data);

        return back()->with('success', 'Report updated successfully.');
    }
}