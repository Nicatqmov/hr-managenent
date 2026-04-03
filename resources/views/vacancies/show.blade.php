<x-app-layout>
    <x-slot name="title">{{ $vacancy->title }} - NAIC ATS</x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('vacancies.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                &larr; Back to Jobs
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <div class="p-6 border-b">
                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $vacancy->title }}</h1>

                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center">
                        <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        {{ $vacancy->location }}
                    </span>
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-indigo-100 text-indigo-700">
                        {{ $vacancy->employment_type->label() }}
                    </span>
                    @if($vacancy->formatted_salary)
                        <span class="text-green-600 font-medium">{{ $vacancy->formatted_salary }}</span>
                    @endif
                </div>

                @if($vacancy->deadline)
                    <div class="mt-4 text-sm">
                        <span class="text-gray-500">Application Deadline:</span>
                        <span class="font-medium {{ $vacancy->isExpired() ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $vacancy->deadline->format('F d, Y') }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Job Description</h2>
                <div class="prose max-w-none">
                    {!! $vacancy->description !!}
                </div>
            </div>

            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Requirements</h2>
                <div class="prose max-w-none whitespace-pre-line">{{ $vacancy->requirements }}</div>
            </div>

            <div class="p-6 bg-gray-50">
                @if($hasApplied)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-green-700 font-medium">You have already applied for this position</span>
                        </div>
                        @if($application)
                            <div class="mt-2 text-sm text-green-600">
                                Status: <span class="font-medium">{{ $application->status->label() }}</span>
                            </div>
                            <a href="{{ route('candidate.applications.show', $application) }}"
                               class="mt-2 inline-block text-sm text-indigo-600 hover:text-indigo-700">
                                View your application &rarr;
                            </a>
                        @endif
                    </div>
                @elseif($vacancy->canAcceptApplications())
                    @auth
                        @if(auth()->user()->isCandidate())
                            <a href="{{ route('candidate.applications.create', $vacancy) }}"
                               class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                                Apply Now
                            </a>
                        @endif
                    @else
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                                Login to Apply
                            </a>
                            <span class="text-gray-500">or</span>
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center px-6 py-3 border border-indigo-600 text-indigo-600 font-medium rounded-lg hover:bg-indigo-50">
                                Create an Account
                            </a>
                        </div>
                    @endauth
                @else
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <span class="text-red-700">This vacancy is no longer accepting applications.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
