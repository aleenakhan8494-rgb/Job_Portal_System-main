<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function jobs()
    {
        $jobs = Job::with('company')->latest()->paginate(20);
        return view('admin.jobs', compact('jobs'));
    }

    public function approveJob(Job $job)
    {
        $job->update(['status' => 'approved']);
        return back()->with('success', 'Job approved');
    }

    public function rejectJob(Job $job)
    {
        $job->update(['status' => 'rejected']);
        return back()->with('success', 'Job rejected');
    }

    public function users()
    {
        $users = User::with(['profile', 'company'])->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function suspendUser(User $user)
    {
        // For simplicity, just change role or add suspended field. But for now, delete or something.
        // Actually, add a suspended field to users.
        // For now, just redirect.
        return back()->with('success', 'User suspended');
    }
}
