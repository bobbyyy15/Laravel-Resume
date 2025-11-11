@php
    // This partial is now used by index.blade.php, edit.blade.php, and show.blade.php
    // It expects a $user variable (which is an instance of the Resume model)
    $skills = $user->skills_array ?? (json_decode($user->skills, true) ?? []);
    $is_public = $is_public ?? false; // A flag to know if this is the public view
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 bg-gray-800 text-white p-6 md:p-10 rounded-xl shadow-2xl border border-blue-800/20">

    <!-- Left Column: Personal and Contact -->
    <div class="md:col-span-1 border-r border-gray-700 md:pr-6">
        <div class="flex flex-col items-center mb-6">
            @if($user->profile_picture)
                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full object-cover border-4 border-blue-600 shadow-lg">
            @else
                <!-- Placeholder if no image -->
                <div class="w-32 h-32 rounded-full bg-gray-700 flex items-center justify-center text-4xl text-gray-400 border-4 border-blue-600 shadow-lg">{{ $user->name[0] ?? '?' }}</div>
            @endif
            <h2 class="text-3xl font-bold mt-4 text-center">{{ $user->name ?? 'N/A' }}</h2>
        </div>

        <p class="text-sm text-gray-400 mb-6 border-b border-gray-700 pb-4">
            {{ $user->summary_qualifications ?? 'Summary not provided.' }}
        </p>

        <!-- Contact -->
        <h3 class="text-lg font-semibold text-blue-400 mb-2 border-b border-gray-900 pb-1">Contact</h3>
        <ul class="space-y-1 text-sm">
            <li class="flex items-start">
                <span class="mr-2 text-blue-500">📍</span>
                <span>{{ $user->contact_address ?? 'N/A' }}</span>
            </li>
            <li class="flex items-start">
                <span class="mr-2 text-blue-500">📞</span>
                <span>{{ $user->contact_phone ?? 'N/A' }}</span>
            </li>
            <li class="flex items-start">
                <span class="mr-2 text-blue-500">✉️</span>
                <a href="mailto:{{ $user->email }}" class="hover:text-blue-300">{{ $user->email ?? 'N/A' }}</a>
            </li>
            @if($user->linkedin_url)
                <li class="flex items-start">
                    <span class="mr-2 text-blue-500">🔗</span>
                    <a href="{{ $user->linkedin_url }}" target="_blank" class="hover:text-blue-300">LinkedIn</a>
                </li>
            @endif
            @if($user->behance_url)
                <li class="flex items-start">
                    <span class="mr-2 text-blue-500">🖼️</span>
                    <a href="{{ $user->behance_url }}" target="_blank" class="hover:text-blue-300">Behance</a>
                </li>
            @endif
        </ul>

        <!-- Skills -->
        <h3 class="text-lg font-semibold text-blue-400 mt-6 mb-2 border-b border-gray-900 pb-1">Skills</h3>
        <ul class="list-disc list-inside text-sm space-y-1">
            @forelse($skills as $skill)
                <li>{{ trim($skill) }}</li>
            @empty
                <li class="text-gray-500">Skills not listed.</li>
            @endforelse
        </ul>
    </div>

    <!-- Right Column: Details -->
    <div class="md:col-span-2 space-y-8">

        <!-- Profile (Full Statement) -->
        <div>
            <h3 class="text-xl font-bold text-blue-300 border-b border-gray-700 pb-1 mb-3">Profile</h3>
            <p class="text-gray-300">{{ $user->summary_qualifications ?? 'A brief professional summary.' }}</p>
        </div>

        <!-- Education -->
        <div>
            <h3 class="text-xl font-bold text-blue-300 border-b border-gray-700 pb-1 mb-3">Education</h3>
            <div class="text-gray-300 leading-relaxed">
                {!! nl2br(e($user->education_details ?? 'Education details are not yet entered.')) !!}
            </div>
        </div>

        <!-- Organizations -->
        <div>
            <h3 class="text-xl font-bold text-blue-300 border-b border-gray-700 pb-1 mb-3">Organizations</h3>
            <div class="text-gray-300 leading-relaxed">
                {!! nl2br(e($user->organizations_details ?? 'Organization memberships are not yet entered.')) !!}
            </div>
        </div>

        <!-- Languages -->
        <div>
            <h3 class="text-xl font-bold text-blue-300 border-b border-gray-700 pb-1 mb-3">Languages</h3>
            <div class="text-gray-300 leading-relaxed">
                {!! nl2br(e($user->languages_details ?? 'Language proficiencies are not yet entered.')) !!}
            </div>
        </div>

        @if ($is_public)
            <div class="text-right pt-4 border-t border-gray-700 text-xs text-gray-500">
                Public profile viewed on {{ now()->format('M d, Y') }}
            </div>
        @endif
    </div>
</div>
