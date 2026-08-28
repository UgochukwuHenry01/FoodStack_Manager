@extends('admin.layouts.app')

@section('admin-content')
<div class="container p-4">
    <h1 class="text-2xl font-bold mb-4">Pending Supermarket Approvals</h1>

    @if(session('status'))
        <div class="p-2 bg-green-100 text-green-800 mb-4">{{ session('status') }}</div>
    @endif

    <table class="w-full table-auto bg-white shadow-sm">
        <thead>
            <tr class="text-left bg-gray-100">
                <th class="p-2">ID</th>
                <th class="p-2">Name</th>
                <th class="p-2">Address</th>
                <th class="p-2">Phone</th>
                <th class="p-2">User</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pending as $supermarket)
                <tr>
                    <td class="p-2">{{ $supermarket->id }}</td>
                    <td class="p-2">{{ $supermarket->name }}</td>
                    <td class="p-2">{{ $supermarket->address }}</td>
                    <td class="p-2">{{ $supermarket->phone }}</td>
                    <td class="p-2">{{ $supermarket->user->email ?? '—' }}</td>
                    <td class="p-2">
                        <a href="{{ route('admin.supermarkets.show', $supermarket) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">No pending supermarket registrations</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
