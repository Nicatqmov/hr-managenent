<x-app-layout>
    <x-slot name="title">Application Details - NAIC ATS</x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('candidate.applications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                &larr; Back to Applications
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <div class="p-6 border-b">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $application->vacancy->title }}</h1>
                        <p class="mt-1 text-gray-500">{{ $application->vacancy->location }}</p>
                    </div>
                    <span class="px-4 py-2 text-sm font-medium rounded-full
                        @if($application->status->value === 'hired') bg-green-100 text-green-800
                        @elseif($application->status->value === 'rejected') bg-red-100 text-red-800
                        @elseif($application->status->value === 'withdrawn') bg-gray-100 text-gray-800
                        @elseif($application->status->value === 'interview') bg-purple-100 text-purple-800
                        @elseif($application->status->value === 'offer') bg-indigo-100 text-indigo-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ $application->status->label() }}
                    </span>
                </div>
            </div>

            <div class="p-6 border-b bg-gray-50">
                <div class="grid gap-6 md:grid-cols-3">
                    <div>
                        <p class="text-sm text-gray-500">Applied On</p>
                        <p class="font-medium text-gray-900">{{ $application->created_at->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">CV Submitted</p>
                        <p class="font-medium text-gray-900">{{ $application->cv_original_name }}</p>
                    </div>
                    @if($application->screening_score !== null)
                        <div>
                            <p class="text-sm text-gray-500">Match Score</p>
                            <p class="font-medium
                                @if($application->screening_score >= 70) text-green-600
                                @elseif($application->screening_score >= 40) text-yellow-600
                                @else text-red-600
                                @endif">
                                {{ number_format($application->screening_score, 0) }}%
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            @if($application->cover_letter)
                <div class="p-6 border-b">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Cover Letter</h2>
                    <div class="prose max-w-none text-gray-600 whitespace-pre-line">{{ $application->cover_letter }}</div>
                </div>
            @endif

            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Application Timeline</h2>
                <div class="space-y-4">
                    @foreach($application->statusHistory as $history)
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="font-medium text-gray-900">{{ $history->transition_label }}</p>
                                <p class="text-sm text-gray-500">{{ $history->created_at->format('M d, Y H:i') }}</p>
                                @if($history->notes)
                                    <p class="mt-1 text-sm text-gray-600">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <div class="flex items-center gap-4">
                    <a href="{{ route('candidate.applications.download-cv', $application) }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download CV
                    </a>

                    @if($application->isActive())
                        <form method="POST" action="{{ route('candidate.applications.withdraw', $application) }}"
                              onsubmit="return confirm('Are you sure you want to withdraw this application?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-red-300 text-red-700 font-medium rounded-lg hover:bg-red-50">
                                Withdraw Application
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
