<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // If not logged in OR not admin → redirect to login
        if (!Auth::check() || !Auth::user()->is_admin) {  
            return redirect()->route('admin.login')
                             ->with('error', 'You must be admin to access this.');
        }

        return $next($request); // ✅ Allow access
    }
}