<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chef;

class EnsureNotChef
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        // If user already has a chef profile, redirect to dashboard
        if (Chef::where('user_id', $user->id)->exists()) {
            return redirect()->route('chef.dashboard')->with('error', 'You already have a chef profile.');
        }

        return $next($request);
    }
}
