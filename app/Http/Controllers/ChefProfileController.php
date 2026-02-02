<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChefProfileRequest;
use App\Http\Requests\UploadCertificationRequest;
use App\Http\Requests\UploadPortfolioRequest;
use App\Models\ChefCertification;
use App\Models\ChefPortfolio;
use App\Models\Chef;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChefProfileController extends Controller
{
    public function create()
    {
        $chef = auth()->user()->chef ?? new Chef();
        return view('chef.register', compact('chef'));
    }

    public function store(StoreChefProfileRequest $request)
    {
        $user = auth()->user();

        $data = $request->only([
            'name', 'restaurant_name', 'location', 'phone',
            'specialty', 'years_experience', 'bio', 'hourly_rate', 'per_meal_rate'
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('chefs/avatars', 'public');
            $data['avatar'] = $path;
        }

        $chef = Chef::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('chef.dashboard')->with('status', 'Profile saved');
    }

    public function uploadCertification(UploadCertificationRequest $request)
    {
        $chef = auth()->user()->chef;
        if (! $chef) {
            return back()->withErrors(['chef' => 'Chef profile required']);
        }

        $file = $request->file('file');
        $path = $file->store('chefs/certifications', 'public');

        $cert = ChefCertification::create([
            'chef_id' => $chef->id,
            'title' => $request->input('title'),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
        ]);

        return redirect()->back()->with('status', 'Certification uploaded');
    }

    public function uploadPortfolio(UploadPortfolioRequest $request)
    {
        $chef = auth()->user()->chef;
        if (! $chef) {
            return back()->withErrors(['chef' => 'Chef profile required']);
        }

        $image = $request->file('image');
        $path = $image->store('chefs/portfolios', 'public');

        ChefPortfolio::create([
            'chef_id' => $chef->id,
            'image_path' => $path,
            'caption' => $request->input('caption'),
        ]);

        return redirect()->back()->with('status', 'Portfolio image uploaded');
    }
}
