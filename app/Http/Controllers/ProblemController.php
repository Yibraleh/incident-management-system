<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use Illuminate\Http\Request;

class ProblemController extends Controller
{
    /**
     * Display all problems for IT dashboard.
     */
    public function index()
    {
        $problems = Problem::with('user')->latest()->get();
        return view('it.dashboard', compact('problems'));
    }

    /**
     * Store a newly created problem from employee dashboard.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Problem::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Your request has been submitted and forwarded to IT.');
    }

    /**
     * Update the status of a problem (IT only).
     */
   public function updateStatus($id, $status)
{
    $problem = Problem::findOrFail($id);

    // Validate status
    if (!in_array($status, ['pending', 'in_progress', 'resolved'])) {
        return redirect()->back()->with('error', 'Invalid status!');
    }

    // Enforce workflow: pending → in_progress → resolved
    if ($problem->status === 'pending' && $status === 'in_progress') {
        $problem->status = 'in_progress';
    } elseif ($problem->status === 'in_progress' && $status === 'resolved') {
        $problem->status = 'resolved';
    } else {
        return redirect()->back()->with('error', 'Invalid status transition!');
    }

    $problem->save();

    return redirect()->back()->with('success', 'Problem status updated!');
}


public function markInProgress($id)
{
    $problem = Problem::findOrFail($id);
    $problem->status = 'in_progress';
    $problem->it_member_id = auth()->id();
    $problem->save();
}

public function markResolved($id)
{
    $problem = Problem::findOrFail($id);
    $problem->status = 'resolved';
    $problem->it_member_id = auth()->id();
    $problem->save();
}



}
