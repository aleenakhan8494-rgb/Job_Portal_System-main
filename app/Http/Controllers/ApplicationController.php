<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function apply(Request $request, Job $job)
    {
        if (!auth()->check() || !auth()->user()->isJobSeeker()) {
            return redirect()->route('login');
        }

        $request->validate([
            'cover_letter' => 'nullable|string|max:1000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        } elseif (auth()->user()->profile && auth()->user()->profile->resume_path) {
            $resumePath = auth()->user()->profile->resume_path;
        }

        $application = JobApplication::create([
            'job_id' => $job->id,
            'user_id' => auth()->id(),
            'cover_letter' => $request->cover_letter,
            'resume_path' => $resumePath,
            'applied_at' => now(),
        ]);

        // Notify employer
        Notification::create([
            'user_id' => $job->company->user_id,
            'type' => 'application',
            'message' => "New application for {$job->title} from " . auth()->user()->name,
            'data' => ['job_id' => $job->id, 'application_id' => $application->id],
        ]);

        return back()->with('success', 'Application submitted successfully');
    }

    public function index()
    {
        if (auth()->user()->isJobSeeker()) {
            $applications = auth()->user()->applications()->with('job.company')->get();
            return view('applications.index', compact('applications'));
        } elseif (auth()->user()->isEmployer()) {
            $applications = JobApplication::whereHas('job', function($q) {
                $q->where('company_id', auth()->user()->company->id);
            })->with('job', 'user.profile')->get();
            return view('employer.applications', compact('applications'));
        }
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        if ($application->job->company->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,rejected',
        ]);

        $application->update(['status' => $request->status]);

        // Notify applicant
        Notification::create([
            'user_id' => $application->user_id,
            'type' => 'status_update',
            'message' => "Your application for {$application->job->title} has been {$request->status}",
            'data' => ['job_id' => $application->job_id, 'application_id' => $application->id],
        ]);

        return back()->with('success', 'Status updated');
    }
}
