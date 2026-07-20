<x-guest-layout>

<div class="min-h-screen flex">

    <!-- Left Side -->
    <div class="hidden lg:flex w-1/2 bg-cover bg-center relative"
        style="background-image:url('https://images.unsplash.com/photo-1555244162-803834f70033');">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 flex flex-col justify-center items-center text-white px-10">

            <h1 class="text-5xl font-extrabold mb-6">
                Catering Booking System
            </h1>

            <p class="text-xl text-center">
                Create your account and start booking your perfect event.
            </p>

        </div>

    </div>

    <!-- Right Side -->
    <div class="w-full lg:w-1/2 flex justify-center items-center bg-gradient-to-br from-green-100 via-white to-green-200">

        <div class="backdrop-blur-xl bg-white/80 border border-white/40 rounded-3xl shadow-2xl p-10 w-full max-w-md">

            <div class="text-center mb-8">

                <div class="flex justify-center mb-5">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        class="w-24 h-24 rounded-full shadow-lg">
                </div>

                <h2 class="text-4xl font-bold text-green-700">
                    Create Account
                </h2>

                <p class="text-gray-500 mt-2">
                    Join the Catering Booking System
                </p>

            </div>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <!-- Name -->
                <div class="mb-5">

                    <label class="font-semibold block mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full border rounded-xl px-4 py-3 focus:ring-4 focus:ring-green-300">

                    <x-input-error :messages="$errors->get('name')" class="mt-2"/>

                </div>

                <!-- Email -->
                <div class="mb-5">

                    <label class="font-semibold block mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-4 focus:ring-green-300">

                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>

                </div>

                <!-- Password -->
                <div class="mb-5">

                    <label class="font-semibold block mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-4 focus:ring-green-300">

                    <x-input-error :messages="$errors->get('password')" class="mt-2"/>

                </div>

                <!-- Confirm Password -->
                <div class="mb-6">

                    <label class="font-semibold block mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-4 focus:ring-green-300">

                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-green-600 to-green-800 text-white py-3 rounded-xl font-bold hover:scale-105 duration-300">

                    CREATE ACCOUNT

                </button>

            </form>

            <div class="text-center mt-6">

                Already have an account?

                <a
                    href="{{ route('login') }}"
                    class="text-green-700 font-bold hover:underline">

                    Login Here

                </a>

            </div>

            <hr class="my-6">

            <p class="text-center text-gray-500 text-sm">

                © {{ date('Y') }} Catering Booking System

            </p>

        </div>

    </div>

</div>

</x-guest-layout>