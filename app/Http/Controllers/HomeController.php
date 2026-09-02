<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use App\Models\Postprices;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Dynamic data for the dashboard home
        $topChefs = Chef::latest()->take(6)->get();
        $latestPostPrices = Postprices::with('food')->latest()->take(6)->get();

        // Temporary testimonial data — replace with DB model when available
        $testimonials = [
            [
                'name' => 'Aisha Bello',
                'title' => 'Market Trader',
                'quote' => "MarketCore helped me track prices and saved me weekly on purchases.",
                'avatar' => asset('images/testimonial-placeholder.svg')
            ],
            [
                'name' => 'Emeka Okafor',
                'title' => 'Home Cook',
                'quote' => "Love the Delicious Bite service — fast and tasty!",
                'avatar' => asset('images/testimonial-placeholder.svg')
            ],
            [
                'name' => 'Chinelo U',
                'title' => 'Chef',
                'quote' => "Registering as a chef brought new customers to my business.",
                'avatar' => asset('images/testimonial-placeholder.svg')
            ],
        ];

        return view('dashboard.home', compact('topChefs', 'latestPostPrices', 'testimonials'));
    }
}
