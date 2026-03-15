@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-4">
    <div class="w-full max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-slate-900">Create Account</h2>
                <p class="text-slate-500 mt-2">Join thousands of job seekers and employers</p>
            </div>

            <div class="space-y-6">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center">
                <p class="text-slate-600">Already have an account?
                    <a href="{{ route('login') }}" class="text-emerald-500 hover:text-emerald-600 font-semibold">Sign In</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection