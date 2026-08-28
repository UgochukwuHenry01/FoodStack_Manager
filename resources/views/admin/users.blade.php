@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Users</h1>

        <div class="bg-white rounded shadow p-4">
            <table class="w-full table-auto">
                <thead>
                    <tr class="text-left">
                        <th class="p-2">#</th>
                        <th class="p-2">Name</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Admin</th>
                        <th class="p-2">Joined</th>
                        <th class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t">
                            <td class="p-2">{{ $user->id }}</td>
                            <td class="p-2">{{ $user->name }}</td>
                            <td class="p-2">{{ $user->email }}</td>
                            <td class="p-2">{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                            <td class="p-2">{{ $user->created_at->diffForHumans() }}</td>
                            <td class="p-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-800 mr-2">Edit</a>
                                <a href="{{ route('admin.users.contact', $user) }}" class="text-green-600 hover:text-green-800 mr-2">Contact</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
