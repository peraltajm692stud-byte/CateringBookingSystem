<!DOCTYPE html>
<html>
<head>

    <title>Add Catering Package</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Catering Package</h2>

@if ($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('packages.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Package Name</label>

<input type="text"
name="package_name"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control">

</div>

<div class="mb-3">

<label>Maximum Pax</label>

<input
type="number"
name="max_pax"
class="form-control">

</div>

<button class="btn btn-success">

Save Package

</button>

<a href="{{ route('packages.index') }}"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</body>
</html>