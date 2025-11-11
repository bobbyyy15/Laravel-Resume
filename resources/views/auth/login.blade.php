<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Resume System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center font-sans" style="background: linear-gradient(135deg, #0d1117, #161b22, #0d1117);">

    <div class="login-card w-full max-w-sm p-8 rounded-2xl shadow-2xl bg-gray-800 bg-opacity-80 backdrop-blur-md border border-blue-700/50">

        <!-- Avatar -->
        <div class="avatar w-20 h-20 rounded-full bg-gray-900 flex items-center justify-center mx-auto -mt-20 border-4 border-blue-500">
            <i class="fa fa-user fa-2x text-blue-500"></i>
        </div>

        <h2 class="text-center text-3xl font-bold mt-6 mb-8">Admin Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="sr-only">Email</label>
                <input type="email" name="email" id="email" placeholder="Email ID" required
                       class="w-full px-4 py-3 bg-gray-900 text-white rounded-lg border border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500/50 outline-none">
            </div>

            <div class="mb-4">
                <label for="password" class="sr-only">Password</label>
                <input type="password" name="password" id="password" placeholder="Password" required
                       class="w-full px-4 py-3 bg-gray-900 text-white rounded-lg border border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500/50 outline-none">
            </div>

            <div class="flex items-center justify-between text-sm text-gray-400 mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded bg-gray-700 border-gray-600 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="#" class="hover:text-blue-400">Forgot Password?</a>
            </div>

            <button type="submit"
                    class="w-full px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-lg transition duration-200">
                LOGIN
            </button>
        </form>

        @if ($errors->any())
            <div class="mt-4 text-red-400 text-sm text-center">
                {{ $errors->first('email') }}
            </div>
        @endif

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-gray-300">← Back to Homepage</a>
        </div>
    </div>

</body>
</html>
