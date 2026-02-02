<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller
{
    public function index()
    {
        $orders = Auth::user()
            ->orders()
            ->with('product')
            ->latest()
            ->paginate(15);

        return OrderResource::collection($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = \App\Models\Product::find($request->product_id);
        $totalPrice = $product->price * $request->quantity;

        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
        ]);

        return (new OrderResource($order->load('product')))->response()->setStatusCode(201);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return new OrderResource($order->load('product'));
    }
}
