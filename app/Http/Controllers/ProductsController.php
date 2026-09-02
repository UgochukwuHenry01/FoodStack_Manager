<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supermarket;
use App\Models\User;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', auth()->id())->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function edit(Product $product)
    {
        // make sure the authenticated user owns this product
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
        return view('products.edit', compact('product'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // associate current user as vendor
        $data['user_id'] = auth()->id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()
            ->route('user.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        // Load product with relationships
        $product->load(['user', 'reviews', 'reviews.user']);
        
        // Get related products (same category, excluding current product)
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->with('user')
            ->limit(4)
            ->get();
        
        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        // ownership already checked in request authorization
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('user.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
        $product->delete();
        return redirect()
            ->route('user.products.index')
            ->with('success', 'Product deleted.');
    }

    public function showStore(Request $request)
    {
        // Get all approved supermarkets
        $approvedSupermarkets = Supermarket::where('is_approved', true)->with('user')->get();
        $approvedVendorIds = $approvedSupermarkets->pluck('user_id');

        // Get current user's supermarket (if they have one)
        $userSupermarket = auth()->check() ? Supermarket::where('user_id', auth()->id())->first() : null;

        $query = Product::with(['user', 'reviews'])->whereIn('user_id', $approvedVendorIds);

        // Search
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

        // Vendor filter (still only approved vendors)
        if ($request->has('vendor') && !empty($request->vendor)) {
            $query->where('user_id', $request->vendor);
        }

        // Supermarket filter
        if ($request->has('supermarket') && !empty($request->supermarket)) {
            $supermarket = Supermarket::find($request->supermarket);
            if ($supermarket && $supermarket->is_approved) {
                $query->where('user_id', $supermarket->user_id);
            }
        }

        // Price range filter
        if ($request->has('min_price') && !empty($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && !empty($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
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
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12);

        // Get unique categories for filter
        $categories = Product::whereIn('user_id', $approvedVendorIds)->distinct()->pluck('category')->filter()->values();

        return view('store', compact('products', 'approvedSupermarkets', 'userSupermarket', 'categories'));
    }

    /**
     * Display products for a specific supermarket/vendor.
     *
     * @param  \App\Models\Supermarket  $supermarket
     * @param  \Illuminate\Http\Request  $request
     */
    public function showSupermarket(Supermarket $supermarket, Request $request)
    {
        if (! $supermarket->is_approved) {
            abort(404);
        }

        $approvedVendorIds = Supermarket::where('is_approved', true)->pluck('user_id');

        $query = Product::with(['user', 'reviews'])
            ->where('user_id', $supermarket->user_id);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }
        
        // Price range filter
        if ($request->has('min_price') && !empty($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && !empty($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }
        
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
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12);
        $vendors = User::whereIn('id', $approvedVendorIds)->get();
        $categories = Product::whereIn('user_id', $approvedVendorIds)->distinct()->pluck('category')->filter()->values();
        $approvedSupermarkets = Supermarket::where('is_approved', true)->with('user')->get();

        return view('store', compact('products', 'vendors', 'categories', 'supermarket', 'approvedSupermarkets'));
    }
}
