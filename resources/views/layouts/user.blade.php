<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 h-screen bg-green-700 text-white">

        <div class="p-6 text-2xl font-bold border-b border-green-500">
            Catering User
        </div>

        <nav class="mt-5">

            <a href="{{ route('dashboard') }}"
               class="block px-6 py-3 hover:bg-green-600">
                🏠 Dashboard
            </a>

            <a href="{{ route('booking.create') }}"
               class="block px-6 py-3 hover:bg-green-600">
                🍽 Book Catering
            </a>

            <a href="{{ route('my.bookings') }}"
               class="block px-6 py-3 hover:bg-green-600">
                📋 My Bookings
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-6 py-3 hover:bg-green-600">
                👤 Profile
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full text-left px-6 py-3 hover:bg-red-600">
                    🚪 Logout
                </button>
            </form>

        </nav>

    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>

</div>

</body>
</html>