@extends('layouts.user')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    My Bookings
</h1>

@if(session('success'))
<div class="bg-green-100 text-green-700 border border-green-400 rounded p-3 mb-5">
    {{ session('success') }}
</div>
@endif

<div class="bg-white shadow rounded-lg overflow-hidden">

<table class="w-full">

    <thead class="bg-green-700 text-white">

        <tr>

            <th class="p-3 text-left">Package</th>
            <th class="p-3 text-left">Event Date</th>
            <th class="p-3 text-left">Venue</th>
            <th class="p-3 text-left">Status</th>

        </tr>

    </thead>

    <tbody>

    @forelse($bookings as $booking)

        <tr class="border-b">

            <td class="p-3">

                {{ $booking->cateringPackage->package_name }}

            </td>

            <td class="p-3">

                {{ $booking->event_date }}

            </td>

            <td class="p-3">

                {{ $booking->venue }}

            </td>

            <td class="p-3">

                @if($booking->status=='Pending')

                    <span class="text-yellow-600 font-bold">
                        Pending
                    </span>

                @elseif($booking->status=='Confirmed')

                    <span class="text-green-700 font-bold">
                        Confirmed
                    </span>

                @else

                    <span class="text-red-600 font-bold">
                        Cancelled
                    </span>

                @endif

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4" class="text-center p-5">

                No bookings found.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

</div>

@endsection