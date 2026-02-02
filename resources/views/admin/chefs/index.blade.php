@extends('admin.layouts.app')

@section('admin-content')
<div class="container p-4">
    <h1 class="text-2xl font-bold mb-4">Pending Chef Approvals</h1>

    @if(session('status'))
        <div class="p-2 bg-green-100 text-green-800 mb-4">{{ session('status') }}</div>
    @endif

    <table class="w-full table-auto bg-white shadow-sm">
        <thead>
            <tr class="text-left bg-gray-100">
                <th class="p-2">ID</th>
                <th class="p-2">Name</th>
                <th class="p-2">Restaurant</th>
                <th class="p-2">User</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pending as $chef)
                <tr>
                    <td class="p-2">{{ $chef->id }}</td>
                    <td class="p-2">{{ $chef->name }}</td>
                    <td class="p-2">{{ $chef->restaurant_name }}</td>
                    <td class="p-2">{{ $chef->user->email ?? '—' }}</td>
                    <td class="p-2">
                        <a href="{{ route('admin.chefs.show', $chef) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
