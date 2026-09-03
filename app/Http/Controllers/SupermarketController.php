<?php

namespace App\Http\Controllers;

use App\Models\Supermarket;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupermarketController extends Controller
{
    public function create()
    {
        // Defensive: if supermarket exists, redirect to dashboard
        $existing = Supermarket::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('supermarket.dashboard')->with('error', 'You already have a supermarket profile.');
        }

        return view('supermarket.register');
    }

    public function store(Request $request)
    {
        // Prevent double-creation as an extra safety
        if (Supermarket::where('user_id', Auth::id())->exists()) {
            return redirect()->route('supermarket.dashboard')->with('error', 'You already have a supermarket profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|max:5120',
            'cover_image' => 'nullable|image|max:10240',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('supermarket_logos', 'public');
        }

        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('supermarket_covers', 'public');
        }

        $supermarket = Supermarket::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'description' => $request->description,
            'logo' => $logoPath,
            'cover_image' => $coverImagePath,
            'is_approved' => false,
        ]);

        return redirect()->route('supermarket.dashboard')->with('success', 'Supermarket registration submitted successfully. Please wait for admin approval.');
    }

    public function dashboard()
    {
        $supermarket = Supermarket::where('user_id', Auth::id())->first();
        if (!$supermarket) {
            return redirect()->route('supermarket.create')->with('error', 'Please create your supermarket profile first.');
        }

        $orders = Order::whereHas('product', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['user', 'product'])
            ->latest()
            ->get();

        return view('supermarket.dashboard', compact('supermarket', 'orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:paid,shipped,delivered',
        ]);

        abort_unless($order->product && $order->product->user_id === Auth::id(), 403);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Display the supermarket's public profile page with products.
     */
    public function show(Supermarket $supermarket, Request $request)
    {
        // Only allow viewing approved supermarkets (unless it's the owner)
        if (!$supermarket->is_approved && $supermarket->user_id !== Auth::id()) {
            abort(404);
        }

        $query = Product::where('user_id', $supermarket->user_id);

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        // Sorting
        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        // Load reviews relationship
        $query->with('reviews');

        // Paginate results
        $products = $query->paginate(12);

        // Get unique categories for this supermarket
        $categories = Product::where('user_id', $supermarket->user_id)
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return view('supermarket.show', compact('supermarket', 'products', 'categories'));
    }
}
