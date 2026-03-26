<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // If accessing game or game/*
            if ($request->is('/') || $request->is('game') || $request->is('game/*')) {
                return route('gameLoginPage');
            }
    
            // For all other routes (dashboard/admin/etc.)
            return route('loginPage');
        }
    }
    
}
