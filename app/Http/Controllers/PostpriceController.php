<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Postprices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostpriceController extends Controller
{
    // Show form and posts
    public function index(Request $request)
    {
        $foods = Food::all();

        $query = Postprices::with('food', 'user')->latest();
        if ($request->query('mine')) {
            $query->where('user_id', Auth::id());
        }

        $posts = $query->paginate(10);

        return view('dashboard.postprice', compact('foods', 'posts'));
    }

    // Show only the create form
    public function create()
    {
        $foods = Food::all();
        return view('dashboard.postform', compact('foods'));
    }

    // Store submitted price
    public function store(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            // allow up to 5MB per image (change as needed)
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10020',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('postprice_images', 'public');
                $imagePaths[] = $path;
            }
        }

        Postprices::create([
            'food_id' => $request->food_id,
            'user_id' => Auth::id(),
            'price' => $request->price,
            'description' => $request->description,
            'images' => json_encode($imagePaths),
        ]);

        return redirect()->route('postprice.index')->with('success', 'Post price submitted successfully!');
    }

    // Show edit form
    public function edit(Postprices $postprice)
    {
        if ($postprice->user_id !== Auth::id()) {
            abort(403);
        }

        $foods = Food::all();
        return view('dashboard.editpostprice', compact('postprice', 'foods'));
    }

    // Update post
    public function update(Request $request, Postprices $postprice)
    {
        if ($postprice->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            // allow up to 5MB per image (change as needed)
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $imagePaths = json_decode($postprice->images) ?? [];
        if ($request->hasFile('images')) {
            // Delete old images
            foreach ($imagePaths as $image) {
                Storage::disk('public')->delete($image);
            }
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('postprice_images', 'public');
                $imagePaths[] = $path;
            }
        }

        $postprice->update([
            'food_id' => $request->food_id,
            'price' => $request->price,
            'description' => $request->description,
            'images' => json_encode($imagePaths),
        ]);

        return redirect()->route('postprice.index')->with('success', 'Post updated successfully!');
    }

    // Delete post
    public function destroy(Postprices $postprice)
    {
        if ($postprice->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete images
        if ($postprice->images) {
            foreach (json_decode($postprice->images) as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $postprice->delete();

        return back()->with('success', 'Post deleted successfully!');
    }
}
