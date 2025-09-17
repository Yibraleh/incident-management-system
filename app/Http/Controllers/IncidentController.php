<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class IncidentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data['reported_by_id'] = auth()->id();

        Incident::create($data);

        return redirect()->back()->with('success', 'Incident submitted successfully!');
    }

    public function index()
    {
        $incidents = Incident::with('reportedBy', 'assignedTo')->latest()->get();
        return view('it-dashboard', compact('incidents'));
    }

    public function assign(Request $request, $id)
    {
        $incident = Incident::findOrFail($id);
        $incident->assigned_to_id = auth()->id();
        $incident->status = 'in_progress';
        $incident->save();

        return redirect()->back()->with('success', 'Incident assigned to you!');
    }

    public function resolve(Request $request, $id)
    {
        $incident = Incident::findOrFail($id);
        $incident->status = 'resolved';
        $incident->save();

        return redirect()->back()->with('success', 'Incident marked as resolved!');
    }

    public function showUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('users.show', compact('user'));
    }
}
