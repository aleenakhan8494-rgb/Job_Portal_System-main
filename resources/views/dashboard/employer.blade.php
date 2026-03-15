@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Employer Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Active Jobs</h3>
            <p class="text-2xl font-bold text-blue-600">{{ $jobs->where('status', 'approved')->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Total Applications</h3>
            <p class="text-2xl font-bold text-green-600">{{ $applications->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-2">Pending Jobs</h3>
            <p class="text-2xl font-bold text-purple-600">{{ $jobs->where('status', 'pending')->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Jobs -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">My Jobs</h2>
            @forelse($jobs as $job)
                <div class="border-b pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
                    <h3 class="font-semibold">{{ $job->title }}</h3>
                    <p class="text-gray-600">{{ $job->location }}</p>
                    <span class="inline-block px-2 py-1 text-xs rounded-full
                        @if($job->status === 'approved') bg-green-100 text-green-800
                        @elseif($job->status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($job->status) }}
                    </span>
                    <div class="mt-2">
                        <a href="{{ route('jobs.show', $job) }}" class="text-blue-600 hover:text-blue-800 mr-4">View</a>
                        <a href="{{ route('jobs.edit', $job) }}" class="text-green-600 hover:text-green-800 mr-4">Edit</a>
                        <a href="{{ route('applications.index') }}" class="text-purple-600 hover:text-purple-800">Applications ({{ $job->applications->count() }})</a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No jobs posted yet.</p>
            @endforelse
        </div>

        <!-- Recent Applications -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Applications</h2>
            @forelse($applications->take(5) as $application)
                <div class="border-b pb-4 mb-4 last:border-b-0 last:pb-0 last:mb-0">
                    <h3 class="font-semibold">{{ $application->job->title }}</h3>
                    <p class="text-gray-600">{{ $application->user->name }}</p>
                    <span class="inline-block px-2 py-1 text-xs rounded-full
                        @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($application->status === 'reviewed') bg-blue-100 text-blue-800
                        @elseif($application->status === 'shortlisted') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($application->status) }}
                    </span>
                    <div class="mt-2">
                        <a href="{{ route('applications.updateStatus', $application) }}" class="text-blue-600 hover:text-blue-800">Update Status</a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No applications yet.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('jobs.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700">Post New Job</a>
        <a href="{{ route('company.edit') }}" class="ml-4 bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700">Edit Company Profile</a>
    </div>
</div>
@endsection