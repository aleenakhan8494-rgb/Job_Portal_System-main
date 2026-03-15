@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1400&q=80')] bg-cover bg-center opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="space-y-6">
                    <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight">Your Gateway to Career Growth</h1>
                    <p class="text-lg text-slate-200 max-w-xl">Discover verified job opportunities, apply quickly, and track application status — all in one place. Build your future with confidence.</p>
                    <div class="flex items-center gap-4 flex-wrap">
                        <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold shadow-lg shadow-emerald-500/30 transition">Start Job Search
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-white/20 text-white hover:bg-white/10 transition">Create Account</a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-300 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.343 4-3s-1.79-3-4-3-4 1.343-4 3 1.79 3 4 3z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c-4.418 0-8 2-8 4v1h16v-1c0-2-3.582-4-8-4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Verified Jobs</h3>
                        <p class="text-sm text-slate-200 mt-2">All listings are verified to keep your search trusted and secure.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-300 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Instant Alerts</h3>
                        <p class="text-sm text-slate-200 mt-2">Get notified when new jobs are posted that match your profile.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-300 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Easy Apply</h3>
                        <p class="text-sm text-slate-200 mt-2">Apply with a single click and manage applications from your dashboard.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-300 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Career Growth</h3>
                        <p class="text-sm text-slate-200 mt-2">Find roles that match your goals and grow your professional journey.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-white">Latest Jobs</h2>
                <p class="text-slate-300 mt-2">Fresh opportunities posted today.</p>
            </div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredJobs as $job)
                <div class="relative rounded-2xl border border-white/10 bg-slate-900/60 p-6 shadow-lg backdrop-blur">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-semibold text-white">{{ $job->title }}</h3>
                            <p class="text-slate-300 mt-1">{{ $job->company->name }}</p>
                        </div>
                        <button class="text-slate-300 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5l7-3 7 3v16a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="mt-4 grid gap-3">
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <span>{{ $job->location }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            <span>3+ years • {{ ucfirst(str_replace('_', ' ', $job->job_type)) }}</span>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-slate-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 118 0 4 4 0 01-8 0z"></path>
                            </svg>
                            <span>{{ $job->applications()->count() }}</span>
                        </div>
                        <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold">
                            Apply
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-slate-900 border border-white/10 rounded-2xl p-10 text-center">
                    <p class="text-slate-300 text-lg">No jobs found.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Footer-like Info Section -->
    <section class="bg-slate-950 text-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center">
                            <span class="text-emerald-200 font-bold">JP</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">JobPortal</h3>
                            <p class="text-sm text-slate-400">Modern job marketplace for developers and professionals.</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400">Connect with top employers and find career opportunities that match your goals. Easy apply, saved jobs, and application tracking.</p>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-white/20">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a6 6 0 00-6 6v3H6v4h3v8h4v-8h3l1-4h-4V8a2 2 0 012-2h3V2z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-white/20">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.3 4.3 0 001.88-2.38 8.6 8.6 0 01-2.72 1.04 4.28 4.28 0 00-7.3 3.9A12.1 12.1 0 013 4.79a4.28 4.28 0 001.33 5.7 4.26 4.26 0 01-1.94-.53v.05a4.28 4.28 0 003.44 4.2 4.3 4.3 0 01-1.93.07 4.28 4.28 0 004 2.98A8.58 8.58 0 012 19.54a12.1 12.1 0 006.56 1.92c7.88 0 12.2-6.53 12.2-12.2 0-.19 0-.38-.01-.57A8.7 8.7 0 0024 5.55a8.5 8.5 0 01-2.54.7z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-white/20">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.04c-5.51 0-9.96 4.45-9.96 9.96 0 4.4 2.86 8.14 6.84 9.46.5.09.68-.22.68-.48 0-.24-.01-.87-.01-1.7-2.78.61-3.37-1.34-3.37-1.34-.45-1.14-1.1-1.44-1.1-1.44-.9-.62.07-.61.07-.61 1 .07 1.53 1.04 1.53 1.04.89 1.53 2.34 1.09 2.91.84.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.56 9.56 0 015 0c1.9-1.29 2.74-1.02 2.74-1.02.55 1.38.2 2.4.1 2.65.64.7 1.02 1.59 1.02 2.68 0 3.84-2.34 4.69-4.57 4.94.36.31.68.92.68 1.85 0 1.33-.01 2.41-.01 2.74 0 .27.18.58.69.48A9.96 9.96 0 0022 12c0-5.51-4.45-9.96-10-9.96z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-white font-semibold mb-4">For Job Seekers</h4>
                        <ul class="space-y-2 text-slate-300 text-sm">
                            <li><a href="{{ route('jobs.index') }}" class="hover:text-white">Browse Jobs</a></li>
                            <li><a href="{{ route('jobs.index') }}" class="hover:text-white">Browse Categories</a></li>
                            <li><a href="#" class="hover:text-white">Job Alerts</a></li>
                            <li><a href="#" class="hover:text-white">Career Resources</a></li>
                            <li><a href="#" class="hover:text-white">Resume Builder</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-semibold mb-4">Company</h4>
                        <ul class="space-y-2 text-slate-300 text-sm">
                            <li><a href="#" class="hover:text-white">About Us</a></li>
                            <li><a href="#" class="hover:text-white">Contact</a></li>
                            <li><a href="#" class="hover:text-white">FAQs</a></li>
                            <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Get In Touch</h4>
                    <div class="space-y-3 text-slate-300 text-sm">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-300 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-white">support@jobportal.com</p>
                                <p class="text-slate-400">We reply within 24h</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-300 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l.4 2M7 7h10l1 5H6L7 7zm0 0l.5 2M7 7l-1 3m14-3l-1 3m-1 7H6a2 2 0 01-2-2V7h18v8a2 2 0 01-2 2z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-white">+92 51 1234 5678</p>
                                <p class="text-slate-400">Mon-Fri 9:00am - 6:00pm</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-300 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.343 4-3s-1.79-3-4-3-4 1.343-4 3 1.79 3 4 3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c-4.418 0-8 2-8 4v1h16v-1c0-2-3.582-4-8-4z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-white">123 Main Street</p>
                                <p class="text-slate-400">City, Country</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 border-t border-slate-800 pt-8 text-sm text-slate-500 flex flex-col md:flex-row md:justify-between gap-4">
                <p>&copy; 2026 JobPortal. All rights reserved.</p>
                <p class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300">✓</span>
                    Secure & Trusted Platform
                </p>
            </div>
        </div>
    </section>
@endsection
