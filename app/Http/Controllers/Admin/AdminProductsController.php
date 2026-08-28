<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductsController extends Controller
{
    public function index()
    {
        $products = Product::with('user')->latest()->get();
        return view('admin.products', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('user', 'reviews');
        return view('admin.products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }
}
