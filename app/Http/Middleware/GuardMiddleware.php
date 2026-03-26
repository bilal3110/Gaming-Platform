<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class GuardMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if (!$guard || !Auth::guard($guard)->check()) {
            return $this->redirectToLogin($guard);
        }

        return $next($request);
    }


    private function redirectToLogin($guard)
    {
        // Define specific login routes for each guard
        $routes = [
            'admin' => 'loginPage',  // Ensure this is a GET route
            'distributor' => 'distributor-login-page', // Ensure this is a GET route
        ];
    
        return isset($routes[$guard])
            ? redirect()->route($routes[$guard])->with('error', 'Unauthorized access.')
            : redirect()->route('login')->with('error', 'Unauthorized access.');
    }    
    
}
