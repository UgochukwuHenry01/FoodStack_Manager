<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BiteController extends Controller
{
    //
    public function index()
    {
        return view('bites.index', [
            'chefs' => Chef::latest()->get()
        ]);
    }

    public function chef(Chef $chef)
    {
        return view('bites.chef', [
            'chef' => $chef,
            'foods' => $chef->foods
        ]);
    }
}


