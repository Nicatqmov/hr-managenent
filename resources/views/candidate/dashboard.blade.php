<x-app-layout>
    <x-slot name="title">Dashboard - NAIC ATS</x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-gray-600">Here's an overview of your job search</p>
        </div>

        @if(!auth()->user()->profile_completed)
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="h-5 w-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-yellow-800">Complete your profile</h3>
                        <p class="text-sm text-yellow-700 mt-1">
                            Add your CV and details to increase your chances of getting hired.
                            <a href="{{ route('candidate.profile.edit') }}" class="font-medium underline">Complete now</a>
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-3 mb-8">
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Applications</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_applications'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Active Applications</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['active_applications'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Interviews</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['interviews'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
            </div>
            <div class="divide-y">
                @forelse($applications->take(5) as $application)
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $application->vacancy->title }}</h3>
                            <p class="text-sm text-gray-500">Applied {{ $application->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 text-sm rounded-full
                                @if($application->status->value === 'hired') bg-green-100 text-green-800
                                @elseif($application->status->value === 'rejected') bg-red-100 text-red-800
                                @elseif($application->status->value === 'interview') bg-purple-100 text-purple-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ $application->status->label() }}
                            </span>
                            <a href="{{ route('candidate.applications.show', $application) }}"
                               class="text-sm text-indigo-600 hover:text-indigo-700">
                                View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        No applications yet.
                        <a href="{{ route('vacancies.index') }}" class="text-indigo-600 hover:text-indigo-700">Browse jobs</a>
                    </div>
                @endforelse
            </div>
            @if($applications->count() > 5)
                <div class="p-4 border-t text-center">
                    <a href="{{ route('candidate.applications.index') }}"
                       class="text-sm text-indigo-600 hover:text-indigo-700">
                        View all applications
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
