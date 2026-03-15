<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\SavedJob;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Job::active()->with('company');

        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        if ($request->has('location') && $request->location) {
            $query->filterByLocation($request->location);
        }

        if ($request->has('type') && $request->type) {
            $query->filterByType($request->type);
        }

        $jobs = $query->paginate(15);

        // Used for filter dropdowns
        $locations = Job::active()->distinct()->pluck('location');
        $types = Job::active()->distinct()->pluck('job_type');

        return view('jobs.index', compact('jobs', 'locations', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'job_type' => 'required|in:full_time,part_time,contract,freelance',
            'deadline' => 'required|date|after:today',
            'requirements' => 'nullable|array',
        ]);

        $company = auth()->user()->company;
        if (!$company) {
            return redirect()->back()->withErrors('Company profile required');
        }

        $job = $company->jobs()->create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'job_type' => $request->job_type,
            'deadline' => $request->deadline,
            'requirements' => $request->requirements,
            'status' => 'pending',
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Job posted successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $job->load('company', 'applications');
        $isSaved = auth()->check() ? SavedJob::where('user_id', auth()->id())->where('job_id', $job->id)->exists() : false;
        return view('jobs.show', compact('job', 'isSaved'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        if ($job->company->user_id !== auth()->id()) {
            abort(403);
        }
        return view('jobs.edit', compact('job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        if ($job->company->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'job_type' => 'required|in:full_time,part_time,contract,freelance',
            'deadline' => 'required|date|after:today',
            'requirements' => 'nullable|array',
        ]);

        $job->update($request->only([
            'title', 'description', 'location', 'salary_min', 'salary_max', 'job_type', 'deadline', 'requirements'
        ]));

        return redirect()->route('jobs.show', $job)->with('success', 'Job updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        if ($job->company->user_id !== auth()->id()) {
            abort(403);
        }

        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully');
    }

    public function save(Job $job)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        SavedJob::firstOrCreate([
            'user_id' => auth()->id(),
            'job_id' => $job->id,
        ]);

        return back()->with('success', 'Job saved');
    }

    public function unsave(Job $job)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        SavedJob::where('user_id', auth()->id())->where('job_id', $job->id)->delete();

        return back()->with('success', 'Job unsaved');
    }
}
