<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\SavedJob;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isJobSeeker()) {
            $applications = $user->applications()->with('job.company')->latest()->take(5)->get();
            $savedJobs = $user->savedJobs()->active()->take(5)->get();
            return view('dashboard.job_seeker', compact('applications', 'savedJobs'));
        } elseif ($user->isEmployer()) {
            $company = $user->company;
            if (!$company) {
                return redirect()->route('company.create');
            }
            $jobs = $company->jobs()->latest()->take(5)->get();
            $applications = $company->jobs()->with('applications')->get()->pluck('applications')->flatten()->take(5);
            return view('dashboard.employer', compact('jobs', 'applications'));
        } elseif ($user->isAdmin()) {
            $stats = [
                'total_jobs' => Job::count(),
                'pending_jobs' => Job::where('status', 'pending')->count(),
                'total_users' => \App\Models\User::count(),
                'employers' => \App\Models\User::where('role', 'employer')->count(),
                'job_seekers' => \App\Models\User::where('role', 'job_seeker')->count(),
            ];
            return view('dashboard.admin', compact('stats'));
        }

        return view('dashboard');
    }
}
