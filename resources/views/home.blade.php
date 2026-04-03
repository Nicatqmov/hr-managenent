<x-app-layout>
    <x-slot name="title">Home - NAIC ATS</x-slot>

    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white">
        <div class="max-w-7xl mx-auto py-24 px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Find Your Dream Job
                </h1>
                <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                    Discover opportunities that match your skills and aspirations.
                    Apply with ease and track your progress.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('vacancies.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-indigo-700 bg-white hover:bg-indigo-50">
                        Browse Jobs
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center px-6 py-3 border-2 border-white text-base font-medium rounded-lg text-white hover:bg-white hover:text-indigo-700">
                            Create Account
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Latest Opportunities</h2>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse(\App\Models\Vacancy::active()->latest('published_at')->take(6)->get() as $vacancy)
                <div class="bg-white rounded-lg shadow-sm border p-6 hover:shadow-md transition-shadow">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="{{ route('vacancies.show', $vacancy) }}" class="hover:text-indigo-600">
                            {{ $vacancy->title }}
                        </a>
                    </h3>
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $vacancy->location }}
                    </div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700">
                            {{ $vacancy->employment_type->label() }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 line-clamp-2">
                        {{ Str::limit(strip_tags($vacancy->description), 120) }}
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('vacancies.show', $vacancy) }}"
                           class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                            View Details &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    No vacancies available at the moment.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('vacancies.index') }}"
               class="inline-flex items-center px-6 py-3 border border-indigo-600 text-base font-medium rounded-lg text-indigo-600 hover:bg-indigo-50">
                View All Jobs
            </a>
        </div>
    </div>

    <div class="bg-gray-100">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Search Jobs</h3>
                    <p class="text-gray-600">Browse through our curated list of opportunities.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Apply Easily</h3>
                    <p class="text-gray-600">Submit your application with just a few clicks.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Track Progress</h3>
                    <p class="text-gray-600">Monitor your application status in real-time.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>