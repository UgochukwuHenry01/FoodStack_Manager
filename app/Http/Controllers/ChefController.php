<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use App\Models\ChefFood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChefController extends Controller
{
    public function create()
    {
        // Defensive: if chef exists, redirect to dashboard
        $existing = Chef::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('chef.dashboard')->with('error', 'You already have a chef profile.');
        }

        return view('chef.register');
    }

    public function store(Request $request)
    {
        // Prevent double-creation as an extra safety
        if (Chef::where('user_id', Auth::id())->exists()) {
            return redirect()->route('chef.dashboard')->with('error', 'You already have a chef profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'restaurant_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'specialty' => 'nullable|string|max:255',
            'years_experience' => 'nullable|integer|min:0',
            'bio' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|max:5120',
            'hourly_rate' => 'nullable|numeric|min:0',
            'per_meal_rate' => 'nullable|numeric|min:0',
            'certifications' => 'nullable|array',
            'certifications.*.title' => 'nullable|string|max:255',
            'certifications.*.file' => 'required_with:certifications.*.title|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'portfolio' => 'nullable|array',
            'portfolio.*.image' => 'required|image|max:5120',
            'portfolio.*.caption' => 'nullable|string|max:255',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('chef_avatars', 'public');
        }

        $chef = Chef::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'restaurant_name' => $request->restaurant_name,
            'location' => $request->location,
            'phone' => $request->phone,
            'specialty' => $request->specialty,
            'years_experience' => $request->years_experience,
            'bio' => $request->bio,
            'avatar' => $avatarPath,
            'hourly_rate' => $request->hourly_rate,
            'per_meal_rate' => $request->per_meal_rate,
        ]);

        // Handle certifications
        if ($request->has('certifications')) {
            foreach ($request->certifications as $cert) {
                if (isset($cert['file'])) {
                    $filePath = $cert['file']->store('chef_certifications', 'public');
                    \App\Models\ChefCertification::create([
                        'chef_id' => $chef->id,
                        'title' => $cert['title'] ?? null,
                        'file_path' => $filePath,
                    ]);
                }
            }
        }

        // Handle portfolio
        if ($request->has('portfolio')) {
            foreach ($request->portfolio as $item) {
                if (isset($item['image'])) {
                    $imagePath = $item['image']->store('chef_portfolio', 'public');
                    \App\Models\ChefPortfolio::create([
                        'chef_id' => $chef->id,
                        'image_path' => $imagePath,
                        'caption' => $item['caption'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('chef.dashboard')->with('success', 'Chef profile created successfully.');
    }

    public function dashboard()
    {
        $chef = Chef::where('user_id', Auth::id())->first();
        if (! $chef) {
            return redirect()->route('chef.create')->with('error', 'Please create your chef profile first.');
        }

        $foods = ChefFood::where('chef_id', $chef->id)->latest()->get();
        return view('chef.dashboard', compact('chef', 'foods'));
    }

    public function createFood()
    {
        $chef = Chef::where('user_id', Auth::id())->firstOrFail();
        return view('chef.create_food', compact('chef'));
    }

    public function storeFood(Request $request)
    {
        $chef = Chef::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            'available' => 'nullable|boolean',
        ]);

        $paths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('chef_food', 'public');
            }
        }

        ChefFood::create([
            'chef_id' => $chef->id,
            'name' => $request->name,
            'price' => $request->price,
            'images' => $paths,
            'available' => $request->filled('available') ? (bool)$request->available : true,
        ]);

        return redirect()->route('chef.dashboard')->with('success', 'Food added.');
    }

    // Public chef profile view (show chef and their available foods)
    public function show(\App\Models\Chef $chef)
    {
        $foods = $chef->foods()->where('available', true)->latest()->get();
        return view('chef.profile', compact('chef', 'foods'));
    }
}
