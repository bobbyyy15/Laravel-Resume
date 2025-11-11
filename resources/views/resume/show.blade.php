<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }}'s Portfolio</title>
    <!-- Assuming your Vite setup injects the CSS here -->
    @vite('resources/css/app.css')

    {{-- ✅ NEW: Added print-only styles --}}
    <style>
        @media print {
            /* Hide the button and footer when printing */
            #download-button, #print-footer {
                display: none;
            }
            /* Ensure the resume card takes up the full page */
            body {
                padding: 0;
                margin: 0;
            }
            .resume-container {
                padding: 0;
                margin: 0;
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body class="bg-gray-900 font-sans antialiased">
    {{-- ✅ NEW: Added 'resume-container' class --}}
    <div class="resume-container min-h-screen py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            {{-- ✅ NEW: Added flex container for Title and Button --}}
            <div class="flex justify-between items-center mb-8 border-b border-blue-700 pb-2">
                <h1 class="text-4xl font-extrabold text-white">
                    {{ $user->name }}'s Resume
                </h1>

                {{-- ✅ NEW: Download Button --}}
                <button id="download-button" onclick="window.print()"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-150">
                    Download as PDF
                </button>
            </div>

            <!-- Include the read-only resume structure -->
            @include('partials.resume_card', ['user' => $user, 'is_public' => true])

            {{-- ✅ NEW: Added 'print-footer' id --}}
            <p id="print-footer" class="text-center text-gray-500 mt-10 text-sm">
                This is a publicly shared, read-only profile.
            </p>
        </div>
    </div>
</body>
</html>
