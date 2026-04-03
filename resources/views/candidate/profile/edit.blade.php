<x-app-layout>
    <x-slot name="title">Edit Profile - NAIC ATS</x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Your Profile</h1>
            <p class="mt-2 text-gray-600">Keep your profile updated to improve your chances</p>
        </div>

        <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data"
              class="bg-white rounded-lg shadow-sm border divide-y">
            @csrf
            @method('PATCH')

            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                               class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                               class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                               class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $user->location) }}"
                               placeholder="City, Country"
                               class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('location') border-red-500 @enderror">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Professional Details</h2>
                <div class="space-y-6">
                    <div>
                        <label for="years_of_experience" class="block text-sm font-medium text-gray-700">Years of Experience</label>
                        <input type="number" name="years_of_experience" id="years_of_experience"
                               value="{{ old('years_of_experience', $user->years_of_experience) }}"
                               min="0" max="50"
                               class="mt-1 block w-32 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('years_of_experience') border-red-500 @enderror">
                        @error('years_of_experience')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="skills" class="block text-sm font-medium text-gray-700">Skills</label>
                        <input type="text" name="skills" id="skills"
                               value="{{ old('skills', is_array($user->skills) ? implode(', ', $user->skills) : $user->skills) }}"
                               placeholder="PHP, Laravel, JavaScript, React..."
                               class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('skills') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">Separate skills with commas</p>
                        @error('skills')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="education" class="block text-sm font-medium text-gray-700">Education</label>
                        <textarea name="education" id="education" rows="3"
                                  class="mt-1 block w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 @error('education') border-red-500 @enderror">{{ old('education', $user->education) }}</textarea>
                        @error('education')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">CV / Resume</h2>

                @if($user->cv_path)
                    <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">{{ $user->cv_original_name }}</p>
                                    <p class="text-sm text-green-600">Current CV</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('candidate.profile.download-cv') }}"
                                   class="text-sm text-indigo-600 hover:text-indigo-700">Download</a>
                                <form method="POST" action="{{ route('candidate.profile.delete-cv') }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-700"
                                            onclick="return confirm('Are you sure you want to delete your CV?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="cv" class="block text-sm font-medium text-gray-700">
                        {{ $user->cv_path ? 'Replace CV' : 'Upload CV' }}
                    </label>
                    <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx"
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-sm text-gray-500">PDF, DOC, or DOCX (max 5MB)</p>
                    @error('cv')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
