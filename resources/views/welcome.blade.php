<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Booking System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center">

    <div class="text-center">

        <h1 class="text-5xl font-bold text-green-700">
            Catering Booking System
        </h1>

        <p class="mt-4 text-gray-600">
            Welcome to our Catering Booking System
        </p>

        <div class="mt-8 space-x-4">

            @guest
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-green-600 text-white px-6 py-3 rounded">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-green-600 text-white px-6 py-3 rounded">
                    Go to Dashboard
                </a>
            @endauth

        </div>

    </div>

</div>

</body>
</html>