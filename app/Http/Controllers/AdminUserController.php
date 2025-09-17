<?php
namespace App\Http\Controllers;

use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['problems' => fn($q) => $q->latest(), 'assignedProblems' => fn($q) => $q->latest()]);
        return view('admin.users.show', compact('user'));
    }
}

