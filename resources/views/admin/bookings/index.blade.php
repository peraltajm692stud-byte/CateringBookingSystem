@extends('layouts.admin')

@section('content')

<div class="bg-white shadow-lg rounded-xl p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-blue-700">
            Booking Management
        </h1>

    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">

        <table class="min-w-full border border-gray-200">

            <thead class="bg-blue-700 text-white">

                <tr>

                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Package</th>
                    <th class="px-4 py-3">Event Date</th>
                    <th class="px-4 py-3">Venue</th>
                    <th class="px-4 py-3">Receipt</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($bookings as $booking)

                <tr class="border-b hover:bg-gray-50">

                    <td class="px-4 py-3">
                        {{ $booking->id }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $booking->customer_name }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $booking->cateringPackage->package_name ?? 'N/A' }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $booking->event_date }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $booking->venue }}
                    </td>

                    {{-- RECEIPT --}}

                    <td class="px-4 py-3">

                        @if($booking->payment_receipt)

                            <button
                                type="button"
                                onclick="openReceipt('{{ asset('storage/'.$booking->payment_receipt) }}')"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded">

                                View Receipt

                            </button>

                        @else

                            <span class="bg-gray-200 text-gray-700 px-3 py-2 rounded">

                                No Receipt

                            </span>

                        @endif

                    </td>

                    {{-- STATUS --}}

                    <td class="px-4 py-3">

                        @if($booking->status=='Pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full font-semibold">

                                Pending

                            </span>

                        @elseif($booking->status=='Confirmed')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">

                                Confirmed

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full font-semibold">

                                Cancelled

                            </span>

                        @endif

                    </td>

                    {{-- ACTIONS --}}

                    <td class="px-4 py-3">

                        <div class="flex flex-wrap gap-2">

                            @if($booking->status=='Pending')

                            <form action="{{ route('admin.bookings.approve',$booking) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">

                                    Confirm

                                </button>

                            </form>

                            @endif

                            @if($booking->status!='Cancelled')

                            <form action="{{ route('admin.bookings.cancel',$booking) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded">

                                    Cancel

                                </button>

                            </form>

                            @endif

                            <form action="{{ route('admin.bookings.destroy',$booking) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this booking?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center py-8 text-gray-500">

                        No bookings found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Receipt Modal -->

<div
    id="receiptModal"
    class="fixed inset-0 bg-black bg-opacity-70 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-xl p-6 max-w-4xl w-11/12 relative">

        <button
            onclick="closeReceipt()"
            class="absolute top-4 right-4 bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded-full">

            ✕

        </button>

        <h2 class="text-2xl font-bold mb-5 text-blue-700">

            Payment Receipt

        </h2>

        <img
            id="receiptImage"
            class="w-full rounded-lg border shadow">

    </div>

</div>

<script>

function openReceipt(image){

    document.getElementById('receiptImage').src = image;

    document.getElementById('receiptModal').classList.remove('hidden');

    document.getElementById('receiptModal').classList.add('flex');

}

function closeReceipt(){

    document.getElementById('receiptModal').classList.remove('flex');

    document.getElementById('receiptModal').classList.add('hidden');

}

window.onclick = function(event){

    let modal=document.getElementById('receiptModal');

    if(event.target==modal){

        closeReceipt();

    }

}

</script>

@endsection