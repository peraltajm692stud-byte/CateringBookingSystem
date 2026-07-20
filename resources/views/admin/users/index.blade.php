@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    User Management
</h1>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded mb-4">
    {{ session('error') }}
</div>
@endif

<div class="bg-white shadow rounded-lg overflow-hidden">

<table class="w-full">

<thead class="bg-blue-700 text-white">

<tr>

<th class="p-3">ID</th>
<th class="p-3">Name</th>
<th class="p-3">Email</th>
<th class="p-3">Role</th>
<th class="p-3">Action</th>

</tr>

</thead>

<tbody>

@foreach($users as $user)

<tr class="border-b">

<td class="p-3">{{ $user->id }}</td>

<td class="p-3">{{ $user->name }}</td>

<td class="p-3">{{ $user->email }}</td>

<td class="p-3">

@if($user->role=="admin")

<span class="text-red-600 font-bold">
Admin
</span>

@else

<span class="text-green-600 font-bold">
User
</span>

@endif

</td>

<td class="p-3">

@if($user->role!="admin")

<form action="{{ route('admin.users.destroy',$user) }}" method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete user?')"
class="bg-red-600 text-white px-3 py-1 rounded">

Delete

</button>

</form>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection