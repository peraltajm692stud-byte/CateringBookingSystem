<!DOCTYPE html>
<html>
<head>

    <title>View Catering Package</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-primary text-white">

            <h3>Catering Package Details</h3>

        </div>

        <div class="card-body">

            <p><strong>Package Name:</strong> {{ $package->package_name }}</p>

            <p><strong>Description:</strong> {{ $package->description }}</p>

            <p><strong>Price:</strong> ₱{{ number_format($package->price,2) }}</p>

            <p><strong>Maximum Pax:</strong> {{ $package->max_pax }}</p>

        </div>

    </div>

    <br>

    <a href="{{ route('packages.index') }}" class="btn btn-secondary">
        Back
    </a>

</div>

</body>
</html>