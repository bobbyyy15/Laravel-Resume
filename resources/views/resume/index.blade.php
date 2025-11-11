<x-app-layout>
    <div class="bg-gray-900 min-h-screen py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <header class="flex justify-between items-center mb-10 pb-4 border-b border-gray-700">
                <h1 class="text-xl text-white">Welcome, {{ $user->name }}</h1>
                <div class="flex space-x-3">
                    <a href="{{ route('resume.edit') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-150">
                        Edit Resume
                    </a>

                    <a href="{{ route('resume.show', $user->id) }}" target="_blank" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white text-sm font-semibold rounded-lg transition duration-150">
                        View Public Link
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition duration-150">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            @if (session('status'))
                <div class="bg-green-500/20 text-green-300 p-4 rounded mb-6 border border-green-500/50">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Include the resume structure (Not public view) -->
            @include('partials.resume_card', ['user' => $user, 'is_public' => false])

        </div>
    </div>
</x-app-layout>
