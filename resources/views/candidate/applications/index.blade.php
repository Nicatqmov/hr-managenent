<x-app-layout>
    <x-slot name="title">My Applications - NAIC ATS</x-slot>

    <div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Applications</h1>
                <p class="mt-2 text-gray-600">Track the status of your job applications</p>
            </div>
            <a href="{{ route('vacancies.index') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                Browse Jobs
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            @forelse($applications as $application)
                <div class="p-6 {{ !$loop->last ? 'border-b' : '' }}">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <a href="{{ route('vacancies.show', $application->vacancy) }}"
                                   class="hover:text-indigo-600">
                                    {{ $application->vacancy->title }}
                                </a>
                            </h3>
                            <div class="flex flex-wrap items-center gap-4 mt-2 text-sm text-gray-500">
                                <span>Applied {{ $application->created_at->format('M d, Y') }}</span>
                                <span>{{ $application->vacancy->location }}</span>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0 flex items-center gap-4">
                            <span class="px-3 py-1 text-sm rounded-full
                                @if($application->status->value === 'hired') bg-green-100 text-green-800
                                @elseif($application->status->value === 'rejected') bg-red-100 text-red-800
                                @elseif($application->status->value === 'withdrawn') bg-gray-100 text-gray-800
                                @elseif($application->status->value === 'interview') bg-purple-100 text-purple-800
                                @elseif($application->status->value === 'offer') bg-indigo-100 text-indigo-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ $application->status->label() }}
                            </span>
                            <a href="{{ route('candidate.applications.show', $application) }}"
                               class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                                View Details
                            </a>
                        </div>
                    </div>

                    @if($application->screening_score !== null)
                        <div class="mt-3">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Match Score:</span>
                                <div class="flex-1 max-w-xs bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full
                                        @if($application->screening_score >= 70) bg-green-500
                                        @elseif($application->screening_score >= 40) bg-yellow-500
                                        @else bg-red-500
                                        @endif"
                                         style="width: {{ min(100, $application->screening_score) }}%"></div>
                                </div>
                                <span class="text-sm font-medium
                                    @if($application->screening_score >= 70) text-green-600
                                    @elseif($application->screening_score >= 40) text-yellow-600
                                    @else text-red-600
                                    @endif">
                                    {{ number_format($application->screening_score, 0) }}%
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No applications yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Start by browsing available jobs.</p>
                    <a href="{{ route('vacancies.index') }}"
                       class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                        Browse Jobs
                    </a>
                </div>
            @endforelse
        </div>

        @if($applications->hasPages())
            <div class="mt-6">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
