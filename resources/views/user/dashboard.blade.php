@extends('layouts.user')

@section('content')

<h1 class="text-3xl font-bold mb-8">

    User Dashboard

</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white rounded-lg shadow p-6">

        <h2 class="text-lg font-bold">

            Welcome {{ auth()->user()->name }}

        </h2>

        <p class="mt-2 text-gray-600">

            Role:
            <strong>{{ auth()->user()->role }}</strong>

        </p>

    </div>

    <div class="bg-white rounded-lg shadow p-6">

        <h2 class="text-lg font-bold">

            Available Packages

        </h2>

        <h1 class="text-4xl mt-3 text-green-700 font-bold">

            {{ \App\Models\CateringPackage::count() }}

        </h1>

    </div>

</div>

<div class="bg-white rounded-lg shadow mt-8 p-6">

    <h2 class="text-xl font-bold">

        Ready to Book?

    </h2>

    <a href="{{ route('booking.create') }}"
        class="mt-5 inline-block bg-green-600 text-white px-6 py-3 rounded">

        Book Catering

    </a>

</div>

@endsection