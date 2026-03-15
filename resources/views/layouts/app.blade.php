<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Job Portal') }} - @yield('title', 'Find Your Dream Job')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-black-100 antialiased">
    <!-- Navigation -->
    <nav class="bg-slate-900/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-semibold text-emerald-300">JobPortal</a>
                </div>
                <div class="hidden md:flex items-center space-x-5">
                    <a href="{{ route('jobs.index') }}" class="text-slate-200 hover:text-white transition">Jobs</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-200 hover:text-white transition">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-200 hover:text-white transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-200 hover:text-white transition">Login</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-emerald-500 hover:bg-emerald-600 text-white font-semibold transition">Register</a>
                    @endauth
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="text-slate-200 hover:text-white focus:outline-none" id="mobile-menu-button">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Mobile menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('jobs.index') }}" class="block px-3 py-2 text-slate-200 hover:text-white">Jobs</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-slate-200 hover:text-white">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-slate-200 hover:text-white">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 text-slate-200 hover:text-white">Login</a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 bg-emerald-500 text-white rounded-md">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mx-4 mt-4 rounded-xl border border-emerald-500 bg-emerald-500/10 px-4 py-3 text-emerald-100" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mx-4 mt-4 rounded-xl border border-rose-500 bg-rose-500/10 px-4 py-3 text-rose-100" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 text-slate-300 py-10 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm">&copy; 2024 Job Portal. All rights reserved.</p>
                <div class="flex items-center gap-6 text-sm">
                    <a href="#" class="text-slate-400 hover:text-white">Privacy</a>
                    <a href="#" class="text-slate-400 hover:text-white">Terms</a>
                    <a href="#" class="text-slate-400 hover:text-white">Support</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
