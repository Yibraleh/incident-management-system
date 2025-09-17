<?php

namespace App\Http\Controllers;
use carbon\Carbon;
use App\Models\Problem;
use App\Models\User;  
use App\Models\PendingUser;

class AdminReportController extends Controller
{
    // Dashboard: simple welcome page
    public function dashboard()
    {
          // Count of overdue problems
    $overdueProblems = Problem::whereIn('status', ['pending', 'in_progress'])
        ->get()
        ->filter(function ($problem) {
            return now()->greaterThan(Carbon::parse($problem->created_at)->addMinutes(2));
        })
        ->count();

        // Count of pending IT/Admin approvals
    $pendingCount = User::where('is_approved', false)
                        ->whereIn('role', ['it','admin'])
                        ->count();


        return view('admin.dashboard', compact('overdueProblems', 'pendingCount')); // no variables
    }

    // Reports: show resolved problems
    public function index()
    {
        $resolvedProblems = Problem::where('status', 'resolved')
        
        ->get();
        return view('admin.reports', compact('resolvedProblems')); // different view
    }

     public function allproblem()
{
    $problems = Problem::with('itMember')->get(); // eager load IT member

    return view('admin.allProblems', compact('problems'));
}


    
public function pendingUsers()
{
    $pendingUsers = PendingUser::all();
    return view('admin.pending_users', compact('pendingUsers'));
}

public function approveUser($id)
{
    $pending = PendingUser::findOrFail($id);

    User::create([
        'name' => $pending->name,
        'email' => $pending->email,
        'password' => $pending->password, // already hashed
        'role' => $pending->role,
    ]);

    $pending->delete();

    return redirect()->back()->with('success', 'User approved successfully.');
}

public function rejectUser($id)
{
    $pending = PendingUser::findOrFail($id);
    $pending->delete(); // remove pending user

    return redirect()->back()->with('success', 'User rejected successfully.');
}

public function manageUsers()
{
    // Fetch all users (exclude admin if you don’t want them deleted)
    $users = User::all();
    return view('admin.manage-users', compact('users'));
}

public function deleteUser($id)
{
    $user = User::find($id);

    if ($user) {
        // Prevent admin from deleting themselves
        if (auth()->id() == $user->id) {
            return redirect()->back()->with('error', 'You cannot delete yourself!');
        }

        $user->delete();
        return redirect()->route('admin.manageUsers')->with('success', 'User deleted successfully.');
    }

    return redirect()->back()->with('error', 'User not found.');
}



}
