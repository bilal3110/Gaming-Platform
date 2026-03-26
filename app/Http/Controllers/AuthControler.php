<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class AuthControler extends Controller
{
    public function login(Request $request)
    {
        $role = $request->role;
        $username = $request->username;
        $password = $request->password;
    
        $guards = [
            'admin' => ['guard' => 'admin', 'field' => 'admin_username'],
            'distributor' => ['guard' => 'distributor', 'field' => 'distributor_id'],
            'agent' => ['guard' => 'agent', 'field' => 'agent_id'],
            'player' => ['guard' => 'player', 'field' => 'player_id']
        ];
    
        if (!isset($guards[$role])) {
            return redirect()->back()->with('error', 'Invalid role selected.');
        }
    
        $guard = $guards[$role]['guard'];
        $field = $guards[$role]['field'];
    
        if (Auth::guard($guard)->attempt([$field => $username, 'password' => $password])) {
            return redirect()->route('dashboard');
        }
    
        return redirect()->back()->with('error', 'Invalid credentials.');
    }

    public function logout(Request $request)
{
    $guards = ['admin', 'distributor','agent','player'];

    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
            Auth::guard($guard)->logout();
            break;
        }
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('loginPage')->with('success', 'Logged out successfully.');
}

}
