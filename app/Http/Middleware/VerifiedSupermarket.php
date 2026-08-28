<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifiedSupermarket
{
    /**
     * Handle an incoming request.
     * Only allow supermarket owners with a registered supermarket.
     * (Products won't be public until supermarket is approved)
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        if (! $user) {
            return redirect()->route('login');
        }

        $supermarket = $user->supermarket;
        
        // User must have a supermarket (approved or pending)
        if (! $supermarket) {
            return redirect()
                ->route('user.index')
                ->with('error', 'You need to register a supermarket first to manage products.');
        }

        return $next($request);
    }
}
