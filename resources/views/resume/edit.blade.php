<x-app-layout>
    <div class="bg-gray-900 min-h-screen py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-white mb-8 border-b border-gray-700 pb-4">✏️ Edit Your Resume</h1>

            <!-- Go Back Link -->
            <div class="mb-4">
                {{-- ✅ FIXED: Changed route from 'portfolio.index' to 'resume.index' --}}
                <a href="{{ route('resume.index') }}" class="text-blue-400 hover:text-blue-300">
                    &larr; Back to Dashboard
                </a>
            </div>

            <form method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data" class="bg-gray-800 p-8 rounded-xl shadow-2xl border border-blue-700/50 space-y-6">
                @csrf

                <h2 class="text-xl font-semibold text-blue-400 mb-4">Personal & Contact Information</h2>

                <!-- Profile Picture Upload -->
                <div class="grid grid-cols-1 md:grid-cols-3 items-center gap-4">
                    <label for="profile_picture" class="block text-sm font-medium text-gray-400">Profile Picture</label>
                    <div class="md:col-span-2">
                        @if($user->profile_picture)
                            <p class="text-xs text-gray-500 mb-2">Current file: <span class="text-blue-400">{{ basename($user->profile_picture) }}</span><img src="{{ asset('storage/' . $user->profile_picture) }}" class="w-16 h-16 rounded-full inline-block ml-4"></p>
                        @endif
                        <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @error('profile_picture')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Name and Email -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input-group label="Full Name" name="name" type="text" :value="old('name', $user->name)" required />
                    <x-input-group label="Email ID" name="email" type="email" :value="old('email', $user->email)" required />
                </div>

                <!-- Contact Fields -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-input-group label="Phone" name="contact_phone" type="text" :value="old('contact_phone', $user->contact_phone)" />
                    <x-input-group label="LinkedIn URL" name="linkedin_url" type="url" :value="old('linkedin_url', $user->linkedin_url)" />
                    <x-input-group label="Behance URL" name="behance_url" type="url" :value="old('behance_url', $user->behance_url)" />
                </div>

                <!-- Address -->
                <x-input-group label="Contact Address" name="contact_address" type="text" :value="old('contact_address', $user->contact_address)" />

                <!-- Summary/Profile Text Area -->
                <x-textarea-group label="Summary of Qualifications / Profile Statement" name="summary_qualifications" :value="old('summary_qualifications', $user->summary_qualifications)" rows="4" />

                <h2 class="text-xl font-semibold text-blue-400 pt-4 mb-4 border-t border-gray-700">Resume Content</h2>

                <!-- Skills -->
                @php $currentSkills = json_decode($user->skills, true) ? implode(', ', json_decode($user->skills, true)) : ''; @endphp
                <x-input-group label="Skills (Comma Separated)" name="skills" type="text" :value="old('skills', $currentSkills)" placeholder="e.g., Python, PostgreSQL, Data Analysis, Tailwind CSS" />

                <!-- Education -->
                <x-textarea-group label="Education Details" name="education_details" :value="old('education_details', $user->education_details)" rows="5" />

                <!-- Organizations -->
                <x-textarea-group label="Organizations" name="organizations_details" :value="old('organizations_details', $user->organizations_details)" rows="3" />

                <!-- Languages -->
                <x-textarea-group label="Languages" name="languages_details" :value="old('languages_details', $user->languages_details)" rows="3" />

                <!-- Save Button -->
                <div class="flex justify-end pt-6">
                    <button type="submit" class="w-full md:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-150">
                        💾 Save All Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
