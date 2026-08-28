@extends('admin.layouts.app')

@section('admin-content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Orders</h1>

        <div class="bg-white rounded shadow p-4">
            <table class="w-full table-auto">
                <thead>
                    <tr class="text-left">
                        <th class="p-2">#</th>
                        <th class="p-2">User</th>
                        <th class="p-2">Product</th>
                        <th class="p-2">Qty</th>
                        <th class="p-2">Total</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Placed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr class="border-t">
                            <td class="p-2">{{ $o->id }}</td>
                            <td class="p-2">{{ $o->user->name ?? '—' }}</td>
                            <td class="p-2">{{ $o->product->name ?? '—' }}</td>
                            <td class="p-2">{{ $o->quantity }}</td>
                            <td class="p-2">₦{{ number_format($o->total_price,2) }}</td>
                            <td class="p-2">{{ ucfirst($o->status) }}</td>
                            <td class="p-2">{{ $o->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection