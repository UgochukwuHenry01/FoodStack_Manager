<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    // Show all food items
    public function index(Request $request)
    {
        $query = Food::query()->with('latestPostPrice');

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($cat = $request->input('category')) {
            $query->where('category', $cat);
        }

        if ($mkt = $request->input('market')) {
            $query->where('market', $mkt);
        }

        switch ($request->input('sort')) {
            case 'low':
                $query->orderBy('price');
                break;

            case 'high':
                $query->orderByDesc('price');
                break;

            case 'recent':
                $query->orderByDesc('updated_at');
                break;
        }

        $foods = $query->paginate(24)->withQueryString();

        $categories = ['Grains', 'Proteins', 'Vegetables', 'Oil & Spices'];
        $markets = ['Lagos', 'Abuja', 'Port Harcourt', 'Kano', 'Ibadan', 'Benin City'];

        return view('dashboard.foodprice', compact(
            'foods',
            'categories',
            'markets'
        ));
    }

    // Delicious Bites ordering page
    public function delicious()
    {
        $foods = Food::all();

        return view('dashboard.deliciousbite', compact('foods'));
    }

    // Show form to create new food price
    public function create()
    {
        return view('food.create');
    }

    // Store new food item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'integer'],
            'image' => ['nullable', 'image'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('foods', 'public');
        }

        Food::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('food.index')
            ->with('success', 'Food item added successfully!');
    }
}