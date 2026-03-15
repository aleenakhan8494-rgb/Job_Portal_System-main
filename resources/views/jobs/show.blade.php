@extends('layouts.app')

@section('title', $job->title . ' - Job Details')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="rounded-3xl bg-slate-900/60 border border-slate-800 shadow-xl">
            <div class="px-8 py-10">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500/20 px-4 py-2 text-sm font-semibold text-emerald-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                {{ ucfirst(str_replace('_', ' ', $job->job_type)) }}
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-900/40 px-4 py-2 text-sm text-slate-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h18M3 12h18M3 19h18"></path>
                                </svg>
                                1 vacancy
                            </span>
                        </div>
                        <h1 class="text-4xl font-bold leading-tight text-white">{{ $job->title }}</h1>
                        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-300">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V10a2 2 0 012-2h2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6M9 16h6"/>
                                </svg>
                                <span class="text-slate-200">{{ $job->company->name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                <span>{{ $job->location }}</span>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            @auth
                                @if(auth()->user()->isJobSeeker())
                                    @if(!$job->applications()->where('user_id', auth()->id())->exists())
                                        <button onclick="document.getElementById('apply-modal').classList.remove('hidden')" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Apply Now
                                        </button>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-700 text-slate-200 font-semibold">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Applied
                                        </span>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Login to Apply
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Login to Apply
                                </a>
                            @endauth

                            @auth
                                @if(auth()->user()->isJobSeeker())
                                    @if($isSaved)
                                        <form method="POST" action="{{ route('jobs.unsave', $job) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-slate-800 border border-slate-700 text-slate-200 hover:bg-slate-700 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Saved
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('jobs.save', $job) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-slate-800 border border-slate-700 text-slate-200 hover:bg-slate-700 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Save
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-white">Application Deadline</h3>
                                    <p class="text-sm text-slate-400">Don't miss this opportunity.</p>
                                </div>
                                <div class="text-emerald-300 bg-emerald-500/10 rounded-full px-3 py-1 text-xs font-semibold">{{ $job->deadline->diffForHumans() }}</div>
                            </div>
                            <div class="mt-6 bg-slate-950/60 border border-slate-700 rounded-2xl p-4">
                                <p class="text-2xl font-semibold text-white">{{ $job->deadline->format('d M Y') }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $job->deadline->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Quick Overview</h3>
                            <div class="space-y-3 text-sm text-slate-300">
                                <div class="flex justify-between">
                                    <span>Posted</span>
                                    <span class="text-slate-200">{{ $job->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Deadline</span>
                                    <span class="text-slate-200">{{ $job->deadline->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Vacancies</span>
                                    <span class="text-slate-200">1</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Experience</span>
                                    <span class="text-slate-200">Not specified</span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">About Employer</h3>
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-slate-800 rounded-xl flex items-center justify-center">
                                        <span class="text-emerald-300 font-semibold">{{ strtoupper(substr($job->company->name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold">{{ $job->company->name }}</p>
                                        <p class="text-slate-400 text-xs">{{ $job->company->location }}</p>
                                    </div>
                                </div>
                                <p class="text-slate-300 text-sm">{{ Str::limit($job->company->description, 110) }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Share This Job</h3>
                            <div class="flex gap-3">
                                <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-slate-700">
                                    <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18 8a3 3 0 100-6 3 3 0 000 6zm-9 8a3 3 0 100-6 3 3 0 000 6zm13 3a3 3 0 100-6 3 3 0 000 6zm-10-1.5l7-4.5m0 0l-7-4.5m7 4.5H8"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-slate-700">
                                    <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.3 4.3 0 001.88-2.38 8.6 8.6 0 01-2.72 1.04 4.28 4.28 0 00-7.3 3.9A12.1 12.1 0 013 4.79a4.28 4.28 0 001.33 5.7 4.26 4.26 0 01-1.94-.53v.05a4.28 4.28 0 003.44 4.2 4.3 4.3 0 01-1.93.07 4.28 4.28 0 004 2.98 8.58 8.58 0 01-5.3 1.83A8.6 8.6 0 012 19.54 12.1 12.1 0 008.13 21c7.88 0 12.2-6.53 12.2-12.2 0-.19 0-.38-.01-.57A8.7 8.7 0 0024 5.55a8.5 8.5 0 01-2.54.7z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-slate-700">
                                    <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2h-4v9H8v-9H4v-4h4V7a4 4 0 014-4h4v5z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-slate-700">
                                    <svg class="w-5 h-5 text-slate-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2a10 10 0 00-3.16 19.48c.5.09.68-.22.68-.48v-1.71c-2.78.61-3.37-1.34-3.37-1.34-.45-1.14-1.1-1.44-1.1-1.44-.9-.62.07-.61.07-.61 1 .07 1.53 1.04 1.53 1.04.89 1.53 2.34 1.09 2.91.84.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.56 9.56 0 015 0c1.9-1.29 2.74-1.02 2.74-1.02.55 1.38.2 2.4.1 2.65.64.7 1.02 1.59 1.02 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85 0 1.33-.01 2.41-.01 2.74 0 .27.18.58.69.48A10 10 0 0012 2z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Apply Modal -->
    <div id="apply-modal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
        <div class="bg-slate-900 rounded-2xl p-8 w-full max-w-lg mx-4 border border-slate-800">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-semibold text-white">Apply for {{ $job->title }}</h2>
                    <p class="text-sm text-slate-400">Fill in your details and submit your application.</p>
                </div>
                <button onclick="document.getElementById('apply-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('applications.apply', $job) }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="text-sm font-medium text-slate-300">Cover Letter</label>
                        <textarea name="cover_letter" rows="4" class="mt-2 w-full rounded-xl bg-slate-900 border border-slate-700 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Tell us why you’re a good fit…"></textarea>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-300">Resume</label>
                        <input type="file" name="resume" accept=".pdf,.doc,.docx" class="mt-2 w-full rounded-xl bg-slate-900 border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                        <p class="text-xs text-slate-500 mt-1">PDF, DOC, or DOCX (max 2MB)</p>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Submit Application
                        </button>
                        <button type="button" onclick="document.getElementById('apply-modal').classList.add('hidden')" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold transition">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection