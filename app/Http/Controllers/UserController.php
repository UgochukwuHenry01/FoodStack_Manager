<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to checkout.');
        }

        // Get cart items for the authenticated user
        $carts = Cart::where('user_id', Auth::id())
            ->with('product', 'product.user')
            ->get();

        // Calculate totals
        $subtotal = $carts->sum(function($cart) {
            return ($cart->product->price ?? 0) * $cart->quantity;
        });
        
        $total = $subtotal; // Shipping is free

        return view('checkout.index', compact('carts', 'subtotal', 'total'));
    }

    public function products()
    {
        return abort(204);
    }

    public function profile()
    {
        return abort(204);
    }
}
