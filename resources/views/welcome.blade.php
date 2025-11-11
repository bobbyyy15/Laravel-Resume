<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ken Patrick Joshua N. Gaa - Portfolio</title>
    {{-- This loads Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col items-center justify-center font-sans">

    <div class="text-center p-8">
        <h1 class="text-5xl md:text-7xl font-extrabold mb-4">
            Hi, It's Ken!
        </h1>
        <p class="text-2xl md:text-3xl text-blue-400">
            An aspiring Web System Expert.
        </p>
        <p class="text-gray-400 mt-6 max-w-xl mx-auto">
            Welcome to my portfolio system. This project demonstrates a full-stack application built with Laravel, PostgreSQL, and Tailwind CSS.
        </p>

        <div class="mt-12 flex flex-col sm:flex-row justify-center gap-4">
            {{-- This button goes to your login page --}}
            <a href="{{ route('login') }}" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-lg transition duration-200">
                Login to Admin
            </a>

            {{-- This button goes to your public resume (for user ID 1) --}}
            <a href="{{ route('resume.show', 1) }}" class="px-8 py-3 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded-lg text-lg transition duration-200">
                View Public Resume
            </a>
        </div>
    </div>

</body>
</html>
