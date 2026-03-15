@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')
<div class="min-h-screen bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-semibold">Explore Opportunities</h1>
                <p class="text-slate-400 mt-1">{{ $jobs->total() }} openings available — find your next role.</p>
            </div>

            <form action="{{ route('jobs.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search jobs..." class="w-full sm:w-72 px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <select name="type" class="w-full sm:w-56 px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All job types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" @if(request('type') === $type) selected @endif>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>

                <select name="location" class="w-full sm:w-56 px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc }}" @if(request('location') === $loc) selected @endif>{{ $loc }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-sm font-semibold">Search</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jobs as $job)
                <div class="relative bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-shadow duration-200">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            @if($job->company->logo_path)
                                <img src="{{ Storage::url($job->company->logo_path) }}" alt="{{ $job->company->name }}" class="w-12 h-12 rounded-xl object-cover">
                            @else
                                <div class="w-12 h-12 bg-emerald-500/20 rounded-xl flex items-center justify-center">
                                    <span class="text-emerald-300 font-semibold text-lg">{{ strtoupper(substr($job->company->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-lg font-semibold text-white leading-tight">
                                    <a href="{{ route('jobs.show', $job) }}" class="hover:text-emerald-300">{{ $job->title }}</a>
                                </h2>
                                <p class="text-slate-400 text-sm">{{ $job->company->name }}</p>
                            </div>
                        </div>

                        <button class="text-slate-400 hover:text-white focus:outline-none" title="Save job">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5l7-3 7 3v16a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-4 space-y-3 text-sm text-slate-300">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.343 4-3s-1.79-3-4-3-4 1.343-4 3 1.79 3 4 3z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c-4.418 0-8 2-8 4v1h16v-1c0-2-3.582-4-8-4z"></path>
                            </svg>
                            <span>{{ $job->location }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                            </svg>
                            <span>{{ collect($job->requirements)->first(fn($r) => str_contains(strtolower($r), 'year')) ?? '3+ years' }} • {{ ucfirst(str_replace('_', ' ', $job->job_type)) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Ends {{ $job->deadline->format('M d') }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 118 0 4 4 0 01-8 0z"></path>
                            </svg>
                            <span>{{ $job->applications()->count() }} applicants</span>
                        </div>
                        <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-400">
                            Apply
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-slate-900 border border-slate-800 rounded-2xl p-10 text-center">
                    <p class="text-slate-300 text-lg">No jobs found matching your criteria.</p>
                    <a href="{{ route('jobs.index') }}" class="inline-block mt-4 text-emerald-300 hover:text-white">Clear filters</a>
                </div>
            @endforelse
        </div>

        @if($jobs->hasPages())
            <div class="mt-10">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection