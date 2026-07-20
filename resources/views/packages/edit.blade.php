<!DOCTYPE html>
<html>
<head>

    <title>Edit Catering Package</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Catering Package</h2>

@if ($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('packages.update',$package) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Package Name</label>

<input
type="text"
name="package_name"
class="form-control"
value="{{ old('package_name',$package->package_name) }}">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control">{{ old('description',$package->description) }}</textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="{{ old('price',$package->price) }}">

</div>

<div class="mb-3">

<label>Maximum Pax</label>

<input
type="number"
name="max_pax"
class="form-control"
value="{{ old('max_pax',$package->max_pax) }}">

</div>

<button class="btn btn-success">

Update Package

</button>

<a href="{{ route('packages.index') }}"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</body>
</html>