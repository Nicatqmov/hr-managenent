<x-app-layout>
    <x-slot name="title">Apply for {{ $vacancy->title }} - NAIC ATS</x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('vacancies.show', $vacancy) }}" class="text-sm text-indigo-600 hover:text-indigo-700">
                &larr; Back to Job Details
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
            <div class="p-6 border-b bg-indigo-50">
                <h1 class="text-xl font-bold text-gray-900">Apply for {{ $vacancy->title }}</h1>
                <p class="text-gray-600">{{ $vacancy->location }} &middot; {{ $vacancy->employment_type->label() }}</p>
            </div>

            <form method="POST" action="{{ route('candidate.applications.store', $vacancy) }}"
                  enctype="multipart/form-data" class="divide-y">
                @csrf

                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Your CV</h2>

                    @if(auth()->user()->cv_path)
                        <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">Your profile CV will be used</p>
                                    <p class="text-sm text-green-600">{{ auth()->user()->cv_original_name }}</p>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mb-2">Or upload a different CV:</p>
                    @else
                        <p class="text-sm text-gray-500 mb-2">Upload your CV (required):</p>
                    @endif

                    <input type="file" name="cv" accept=".pdf,.doc,.docx"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-sm text-gray-500">PDF, DOC, or DOCX (max 5MB)</p>
                    @error('cv')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Cover Letter (Optional)</h2>
                    <textarea name="cover_letter" rows="6"
                              placeholder="Tell us why you're a great fit for this role..."
                              class="block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('cover_letter') border-red-500 @enderror">{{ old('cover_letter') }}</textarea>
                    @error('cover_letter')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-6 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">
                            By submitting, you agree to our terms of service.
                        </p>
                        <button type="submit"
                                class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                            Submit Application
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
