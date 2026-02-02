<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    // Show all food items
    public function index()
    {
        $foods = Food::all();
        return view('dashboard.foodprice', compact('foods'));
    }

    // Delicious Bites ordering page
    public function delicious()
    {
        $foods = Food::all();
        // Load registered chefs with their available foods
        $chefs = \App\Models\Chef::with(['foods' => function($q){ $q->where('available', true); }])->get();

        return view('dashboard.deliciousbite', compact('foods', 'chefs'));
    }

    // Show form to create new food price
    public function create()
    {
        return view('food.create');
    }

    // Store new food item
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'image' => 'nullable|image',
        ]);

        $imagePath = null;

        // If user uploads an image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('foods', 'public');
        }

        Food::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('food.index')->with('success', 'Food item added successfully!');
    }
}
