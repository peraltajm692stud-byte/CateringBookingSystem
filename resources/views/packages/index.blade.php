<!DOCTYPE html>
<html>
<head>

    <title>Catering Packages</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">

        <h2>Catering Packages</h2>

        <a href="{{ route('packages.create') }}" class="btn btn-primary">
            Add Package
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

        <tr>

            <th>ID</th>

            <th>Package Name</th>

            <th>Description</th>

            <th>Price</th>

            <th>Maximum Pax</th>

            <th width="220">Action</th>

        </tr>

        </thead>

        <tbody>

        @forelse($packages as $package)

        <tr>

            <td>{{ $package->id }}</td>

            <td>{{ $package->package_name }}</td>

            <td>{{ $package->description }}</td>

            <td>₱{{ number_format($package->price,2) }}</td>

            <td>{{ $package->max_pax }}</td>

            <td>

                <a href="{{ route('packages.show',$package) }}" class="btn btn-info btn-sm">
                    View
                </a>

                <a href="{{ route('packages.edit',$package) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('packages.destroy',$package) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Delete this package?')"
                        class="btn btn-danger btn-sm">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="6" class="text-center">

                No catering packages found.

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

</body>
</html>