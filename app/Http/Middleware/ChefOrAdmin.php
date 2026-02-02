<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chef;

class ChefOrAdmin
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

        // Admin allowed
        if ($user->is_admin) {
            return $next($request);
        }

        // User must be a chef (have a chef record)
        $isChef = Chef::where('user_id', $user->id)->exists();
        if ($isChef) {
            return $next($request);
        }

        abort(403, 'Forbidden. Only chefs or admin can access this area.');
    }
}
