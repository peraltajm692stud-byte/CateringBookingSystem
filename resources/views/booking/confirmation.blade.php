@extends('booking.layout')

@section('content')

<div style="background:#d1e7dd;color:#0f5132;padding:15px;border-radius:5px;">

Booking submitted successfully!

</div>

<br>

<h2>Booking Details</h2>

<hr>

<p><strong>Customer Name:</strong> {{ $customer_name }}</p>

<p><strong>Package:</strong> {{ $package }}</p>

<p><strong>Event Date:</strong> {{ $event_date }}</p>

<p><strong>Venue:</strong> {{ $venue }}</p>

<p><strong>Status:</strong> Pending</p>

<p><strong>Uploaded Receipt:</strong></p>

<a href="{{ asset('storage/'.$receipt) }}" target="_blank">

View Uploaded File

</a>

<br><br>

<a href="{{ route('booking.create') }}">

<button>Book Again</button>

</a>

@endsection