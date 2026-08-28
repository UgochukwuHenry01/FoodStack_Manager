<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminNotificationsController extends Controller
{
    public function index()
    {
        // For now, return a simple view. You can expand this to show actual notifications.
        return view('admin.notifications');
    }
}
