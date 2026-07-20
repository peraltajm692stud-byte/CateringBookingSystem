@extends('booking.layout')

@section('content')

<h1>Welcome, {{ $name }}!</h1>

<p>
    Welcome to our <strong>Catering Booking System</strong>.
</p>

<p>
    We provide quality catering services for birthdays, weddings,
    corporate events, debuts, and other special occasions.
</p>

<br>

<a href="{{ route('booking.create') }}">
    <button>Book Catering Now</button>
</a>

@endsection