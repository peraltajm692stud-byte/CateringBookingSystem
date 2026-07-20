@extends('booking.layout')

@section('content')

<h2>Catering Booking Form</h2>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('booking.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<label>Customer Name</label>

<input
type="text"
name="customer_name"
class="form-control"
value="{{ old('customer_name') }}">

<br>

<label>Catering Package</label>

<select
name="catering_package_id"
class="form-control">

<option value="">Select Package</option>

@foreach($packages as $package)

<option
value="{{ $package->id }}"
{{ old('catering_package_id')==$package->id ? 'selected' : '' }}>

{{ $package->package_name }}
- ₱{{ number_format($package->price,2) }}

</option>

@endforeach

</select>

<br>

<label>Event Date</label>

<input
type="date"
name="event_date"
class="form-control"
value="{{ old('event_date') }}">

<br>

<label>Venue</label>

<input
type="text"
name="venue"
class="form-control"
value="{{ old('venue') }}">

<br>

<label>Proof of Payment</label>

<input
type="file"
name="payment_receipt"
class="form-control">

<br>

<button class="btn btn-primary">

Submit Booking

</button>

</form>

@endsection