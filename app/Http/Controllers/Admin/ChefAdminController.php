<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chef;
use App\Notifications\ChefApprovedNotification;
use App\Notifications\ChefRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ChefAdminController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $pending = Chef::where('is_approved', false)->latest()->get();
        return view('admin.chefs.index', compact('pending'));
    }

    public function show(Chef $chef)
    {
        $this->authorizeAdmin();
        return view('admin.chefs.show', compact('chef'));
    }

    public function approve(Request $request, Chef $chef)
    {
        $this->authorizeAdmin();
        $chef->is_approved = true;
        $chef->save();

        $chef->user->notify(new ChefApprovedNotification($chef));

        return redirect()->route('admin.chefs.index')->with('status', 'Chef approved');
    }

    public function reject(Request $request, Chef $chef)
    {
        $this->authorizeAdmin();
        $chef->is_approved = false;
        $chef->save();

        $chef->user->notify(new ChefRejectedNotification($chef, $request->input('reason')));

        return redirect()->route('admin.chefs.index')->with('status', 'Chef rejected');
    }

    protected function authorizeAdmin()
    {
        if (! auth()->check() || ! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
