@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 text-black-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold">Job Seeker Dashboard</h1>
                <p class="text-slate-400 mt-2">Track your applications, save roles, and complete your profile to boost your chances.</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Browse Jobs
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl shadow-slate-950/40">
                <h3 class="text-lg font-semibold text-slate-200 mb-2">My Applications</h3>
                <p class="text-4xl font-bold text-emerald-300">{{ $applications->count() }}</p>
                <p class="text-sm text-slate-400 mt-2">Applications submitted</p>
            </div>

            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl shadow-slate-950/40">
                <h3 class="text-lg font-semibold text-slate-200 mb-2">Saved Jobs</h3>
                <p class="text-4xl font-bold text-emerald-300">{{ $savedJobs->count() }}</p>
                <p class="text-sm text-slate-400 mt-2">Jobs you bookmarked</p>
            </div>

            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl shadow-slate-950/40">
                <h3 class="text-lg font-semibold text-slate-200 mb-2">Profile Completion</h3>
                <p class="text-4xl font-bold text-emerald-300">{{ auth()->user()->profile ? '100%' : '0%' }}</p>
                <p class="text-sm text-slate-400 mt-2">Complete your profile to improve match rate</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl shadow-slate-950/40">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-100">Recent Applications</h2>
                        <p class="text-sm text-slate-400 mt-1">Track your application status in one place.</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-800/60 px-3 py-1 text-xs text-slate-200">
                        {{ $applications->count() }} total
                    </span>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse($applications as $application)
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/40 p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-base font-semibold text-white">{{ $application->job->title }}</h3>
                                    <p class="text-sm text-slate-400">{{ $application->job->company->name }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold"
                                      @if($application->status === 'pending') class="bg-amber-500/15 text-amber-200"
                                      @elseif($application->status === 'reviewed') class="bg-sky-500/15 text-sky-200"
                                      @elseif($application->status === 'shortlisted') class="bg-emerald-500/15 text-emerald-200"
                                      @else class="bg-rose-500/15 text-rose-200" @endif>
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                            <div class="mt-3 text-sm text-slate-400">
                                Applied {{ $application->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400">You haven't applied for any jobs yet. Browse open roles to get started.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl bg-slate-900/60 border border-slate-800 p-6 shadow-xl shadow-slate-950/40">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-100">Saved Jobs</h2>
                        <p class="text-sm text-slate-400 mt-1">Jobs you marked as interesting.</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-800/60 px-3 py-1 text-xs text-slate-200">
                        {{ $savedJobs->count() }} total
                    </span>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse($savedJobs as $job)
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/40 p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-base font-semibold text-white">{{ $job->title }}</h3>
                                    <p class="text-sm text-slate-400">{{ $job->company->name }} · {{ $job->location }}</p>
                                </div>
                                <a href="{{ route('jobs.show', $job) }}" class="text-emerald-300 hover:text-emerald-200 text-sm font-semibold">View</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400">No saved jobs yet. Save roles to review them later.</p>
                    @endforelse
                </div>

                <div class="mt-6">
                    @if(!auth()->user()->profile)
                        <a href="{{ route('profile.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">
                            Complete Your Profile
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection