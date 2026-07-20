<x-guest-layout>

<div class="min-h-screen bg-gray-100">

    <div class="grid lg:grid-cols-2 min-h-screen">

        <!-- LEFT SIDE -->
        <div class="hidden lg:flex relative overflow-hidden">

            <img
                src="{{ asset('images/login-bg.jpg') }}"
                class="absolute inset-0 w-full h-full object-cover">

            <div class="absolute inset-0 bg-gradient-to-br from-green-900/80 via-black/60 to-green-700/70"></div>

            <div class="relative z-10 flex flex-col justify-center px-16 text-white">

                <img
    src="{{ asset('images/logo.png') }}"
    class="w-32 h-32 rounded-full shadow-2xl mb-8 animate-bounce">

                <h1 class="text-6xl font-extrabold leading-tight">

                    Catering

                    <br>

                    Booking

                    <br>

                    System

                </h1>

                <p class="mt-8 text-xl leading-9 text-gray-200 max-w-xl">

                    Plan unforgettable events with ease.

                    Book catering packages online,

                    upload your payment receipt,

                    and receive confirmation instantly.

                </p>

                <div class="grid grid-cols-2 gap-6 mt-12">

                    <div class="bg-white/90 backdrop-blur-xl rounded-[35px] shadow-2xl border border-white/40 p-12 w-full max-w-xl">

                        <h2 class="text-4xl font-bold">

                            100+

                        </h2>

                        <p class="mt-2">

                            Successful Events

                        </p>

                    </div>

                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6">

                        <h2 class="text-4xl font-bold">

                            500+

                        </h2>

                        <p class="mt-2">

                            Happy Customers

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="flex justify-center items-center bg-gradient-to-br from-green-100 via-white to-green-200 px-6 py-12">

            <div class="bg-white rounded-3xl shadow-2xl p-10 w-full max-w-lg">

                <div class="text-center">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        class="w-28 h-28 rounded-full mx-auto shadow-xl mb-5">

                    <h2 class="text-5xl font-extrabold text-green-700">

                        Welcome Back 👋

                    </h2>

                   <p class="text-gray-500 mt-4 leading-7">
                        Sign in to manage your catering bookings,
                    upload payments, and monitor booking status.
                    </p>

                </div>

                <x-auth-session-status
                    class="mt-6"
                    :status="session('status')" />

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="mt-8">

                    @csrf

                    <!-- EMAIL -->

                    <div>

                        <label class="font-semibold">

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="mt-2 w-full rounded-xl border-gray-300 focus:ring-green-500 focus:border-green-500">

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"/>

                    </div>

                    <!-- PASSWORD -->

                    <div class="mt-6">

                        <label class="font-semibold">

                            Password

                        </label>

                       <div class="relative mt-2">

    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
        🔒
    </span>

    <input
        id="password"
        type="password"
        name="password"
        class="w-full pl-12 pr-12 rounded-xl border-gray-300">

    <button
        id="togglePassword"
        type="button"
        class="absolute right-4 top-1/2 -translate-y-1/2">
        👁️
    </button>

</div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"/>

                    </div>

                    <!-- REMEMBER -->

                    <div class="flex justify-between items-center mt-8">

                        <label class="flex items-center">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded">

                            <span class="ml-2">

                                Remember Me

                            </span>

                        </label>

                        @if(Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="text-green-700 hover:underline">

                            Forgot Password?

                        </a>

                        @endif

                    </div>

                    <!-- LOGIN -->

                    <button
                        type="submit"
                        class="mt-8 w-full bg-gradient-to-r from-green-600 to-green-800 text-white rounded-xl py-4 font-bold text-lg hover:scale-105 duration-300 shadow-lg">

                        LOGIN

                    </button>

                    <div class="text-center mt-8">

                        Don't have an account?

                        <a
                            href="{{ route('register') }}"
                            class="text-green-700 font-bold">

                            Register Here

                        </a>

                    </div>

                    <hr class="my-8">

                    <p class="text-center text-sm text-gray-500">

                        © {{ date('Y') }}

                        Catering Booking System

                    </p>
                    

                </form>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    if(togglePassword && password){

        togglePassword.addEventListener('click', function(){

            if(password.type === 'password'){

                password.type = 'text';
                this.innerHTML = '🙈';

            }else{

                password.type = 'password';
                this.innerHTML = '👁️';

            }

        });

    }

    // Fade animation
    const card = document.querySelector('.bg-white.rounded-3xl');

    if(card){

        card.style.opacity = 0;
        card.style.transform = "translateY(30px)";

        setTimeout(() => {

            card.style.transition = "all .8s ease";
            card.style.opacity = 1;
            card.style.transform = "translateY(0px)";

        },200);

    }

});

</script>

</x-guest-layout>