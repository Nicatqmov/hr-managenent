<x-app-layout>
    <x-slot name="title">Jobs - NAIC ATS</x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Open Positions</h1>
            <p class="mt-2 text-gray-600">Find your next opportunity</p>
        </div>

        <div class="mb-6 bg-white rounded-lg shadow-sm border p-4">
            <form method="GET" action="{{ route('vacancies.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search jobs..."
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="md:w-48">
                    <select name="type"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All Types</option>
                        @foreach($employmentTypes as $type)
                            <option value="{{ $type->value }}" {{ request('type') === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:w-48">
                    <input type="text" name="location" value="{{ request('location') }}"
                           placeholder="Location"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Search
                </button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse($vacancies as $vacancy)
                <div class="bg-white rounded-lg shadow-sm border p-6 hover:shadow-md transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                                <a href="{{ route('vacancies.show', $vacancy) }}" class="hover:text-indigo-600">
                                    {{ $vacancy->title }}
                                </a>
                            </h2>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-3">
                                <span class="flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ $vacancy->location }}
                                </span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-700">
                                    {{ $vacancy->employment_type->label() }}
                                </span>
                                @if($vacancy->formatted_salary)
                                    <span class="text-green-600 font-medium">{{ $vacancy->formatted_salary }}</span>
                                @endif
                            </div>
                            <p class="text-gray-600 line-clamp-2">
                                {{ Str::limit(strip_tags($vacancy->description), 200) }}
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0 md:ml-6 flex flex-col items-end">
                            @if($vacancy->deadline)
                                <span class="text-sm text-gray-500 mb-2">
                                    Deadline: {{ $vacancy->deadline->format('M d, Y') }}
                                </span>
                            @endif
                            <a href="{{ route('vacancies.show', $vacancy) }}"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-lg border">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No vacancies found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $vacancies->links() }}
        </div>
    </div>
</x-app-layout>
