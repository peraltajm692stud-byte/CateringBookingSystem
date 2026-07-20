<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            👤 My Profile
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- PROFILE CARD -->

            <div class="bg-white shadow-xl rounded-xl overflow-hidden mb-8">

                <div class="bg-gradient-to-r from-blue-700 to-blue-500 h-36"></div>

                <div class="px-8 pb-8">

                    <div class="-mt-16 flex items-center">

                        <div
                            class="w-32 h-32 rounded-full bg-white border-4 border-white shadow-lg flex items-center justify-center text-5xl">

                            👤

                        </div>

                        <div class="ml-6">

                            <h2 class="text-3xl font-bold">

                                {{ Auth::user()->name }}

                            </h2>

                            <p class="text-gray-500">

                                {{ Auth::user()->email }}

                            </p>

                            <div class="mt-3">

                                @if(Auth::user()->role == 'admin')

                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">

                                        Administrator

                                    </span>

                                @else

                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-bold">

                                        Customer

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-3 gap-6 mt-10">

                        <div class="bg-blue-50 rounded-lg p-5">

                            <h3 class="font-bold text-blue-700">
                                Name
                            </h3>

                            <p class="mt-2">
                                {{ Auth::user()->name }}
                            </p>

                        </div>

                        <div class="bg-green-50 rounded-lg p-5">

                            <h3 class="font-bold text-green-700">
                                Email
                            </h3>

                            <p class="mt-2 break-all">
                                {{ Auth::user()->email }}
                            </p>

                        </div>

                        <div class="bg-yellow-50 rounded-lg p-5">

                            <h3 class="font-bold text-yellow-700">
                                Member Since
                            </h3>

                            <p class="mt-2">
                                {{ Auth::user()->created_at->format('F d, Y') }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- UPDATE PROFILE -->

            <div class="bg-white shadow rounded-xl p-6 mb-8">

                <h2 class="text-xl font-bold mb-5 text-blue-700">
                    ✏️ Edit Profile
                </h2>

                @include('profile.partials.update-profile-information-form')

            </div>

            <!-- CHANGE PASSWORD -->

            <div class="bg-white shadow rounded-xl p-6 mb-8">

                <h2 class="text-xl font-bold mb-5 text-green-700">
                    🔒 Change Password
                </h2>

                @include('profile.partials.update-password-form')

            </div>

            <!-- DELETE ACCOUNT -->

            <div class="bg-white shadow rounded-xl p-6">

                <h2 class="text-xl font-bold mb-5 text-red-700">
                    🗑 Delete Account
                </h2>

                @include('profile.partials.delete-user-form')

            </div>

        </div>

    </div>

</x-app-layout>