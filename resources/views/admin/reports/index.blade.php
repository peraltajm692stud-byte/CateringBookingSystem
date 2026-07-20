@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Booking Reports</h1>

    <table class="table-auto w-full border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">Customer</th>
                <th class="border p-2">Package</th>
                <th class="border p-2">Event Date</th>
                <th class="border p-2">Venue</th>
                <th class="border p-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td class="border p-2">{{ $booking->customer_name }}</td>
                    <td class="border p-2">{{ $booking->cateringPackage->package_name ?? 'N/A' }}</td>
                    <td class="border p-2">{{ $booking->event_date }}</td>
                    <td class="border p-2">{{ $booking->venue }}</td>
                    <td class="border p-2">{{ $booking->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border p-2 text-center">
                        No reports available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection