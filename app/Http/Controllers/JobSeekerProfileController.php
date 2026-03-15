<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobSeekerProfileController extends Controller
{
    public function create()
    {
        return view('profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'skills' => 'nullable|array',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Profile::create([
            'user_id' => auth()->id(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'bio' => $request->bio,
            'phone' => $request->phone,
            'location' => $request->location,
            'resume_path' => $resumePath,
            'skills' => $request->skills,
        ]);

        return redirect()->route('dashboard')->with('success', 'Profile created');
    }

    public function edit()
    {
        $profile = auth()->user()->profile;
        if (!$profile) {
            return redirect()->route('profile.create');
        }
        return view('profile.edit_job_seeker', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = auth()->user()->profile;
        if (!$profile) {
            return redirect()->route('profile.create');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'skills' => 'nullable|array',
        ]);

        $data = $request->only(['first_name', 'last_name', 'bio', 'phone', 'location', 'skills']);

        if ($request->hasFile('resume')) {
            if ($profile->resume_path) {
                Storage::disk('public')->delete($profile->resume_path);
            }
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $profile->update($data);

        return back()->with('success', 'Profile updated');
    }
}
