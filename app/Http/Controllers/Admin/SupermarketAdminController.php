<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supermarket;
use App\Notifications\SupermarketApprovedNotification;
use App\Notifications\SupermarketRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class SupermarketAdminController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
        $pending = Supermarket::where('is_approved', false)->latest()->get();
        return view('admin.supermarkets.index', compact('pending'));
    }

    public function show(Supermarket $supermarket)
    {
        $this->authorizeAdmin();
        return view('admin.supermarkets.show', compact('supermarket'));
    }

    public function approve(Request $request, Supermarket $supermarket)
    {
        $this->authorizeAdmin();
        $supermarket->is_approved = true;
        $supermarket->save();

        $supermarket->user->notify(new SupermarketApprovedNotification($supermarket));

        return redirect()->route('admin.supermarkets.index')->with('status', 'Supermarket approved');
    }

    public function reject(Request $request, Supermarket $supermarket)
    {
        $this->authorizeAdmin();
        
        $reason = $request->input('reason');
        
        // Delete the supermarket record if rejected
        $supermarket->delete();

        // Send rejection notification with reason
        $supermarket->user->notify(new SupermarketRejectedNotification($reason));

        return redirect()->route('admin.supermarkets.index')->with('status', 'Supermarket rejected');
    }

    protected function authorizeAdmin()
    {
        if (! auth()->check() || ! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
