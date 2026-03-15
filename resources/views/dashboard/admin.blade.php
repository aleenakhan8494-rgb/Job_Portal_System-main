@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Total Jobs</h3>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total_jobs'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Pending Jobs</h3>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_jobs'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Total Users</h3>
            <p class="text-2xl font-bold text-green-600">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Employers</h3>
            <p class="text-2xl font-bold text-purple-600">{{ $stats['employers'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-4">
                <a href="{{ route('admin.jobs') }}" class="block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center">Manage Jobs</a>
                <a href="{{ route('admin.users') }}" class="block bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-center">Manage Users</a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">System Overview</h2>
            <div class="space-y-4">
                <div class="flex justify-between">
                    <span>Job Seekers:</span>
                    <span class="font-semibold">{{ $stats['job_seekers'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Approved Jobs:</span>
                    <span class="font-semibold">{{ $stats['total_jobs'] - $stats['pending_jobs'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Rejected Jobs:</span>
                    <span class="font-semibold">0</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection