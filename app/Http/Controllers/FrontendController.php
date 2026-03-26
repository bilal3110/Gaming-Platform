<?php

namespace App\Http\Controllers;

use App\Models\Bannner;
use App\Models\Player;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        if(auth()->guard('player')->check()){
        $banners = Bannner::all();
        return view('Frontend.index',compact('banners'));
        }else{
            return redirect()->route('gameLoginPage');
        }
    }

    public function gameLoginPage()
    {
        return view('frontend.login');
    }

    public function gameLogin(Request $request)
    {
        $request->validate([
            'player_id' => 'required',
            'player_password' => 'required',
        ]);
    
        $credentials = [
            'player_id' => $request->player_id,
            'password' => $request->player_password
        ];
    
        if (auth()->guard('player')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('game'); 
        }
    
        return redirect()->back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        auth()->guard('player')->logout();
        return redirect()->route('gameLoginPage');
    }

    public function updatePlayerPasswordUI(Request $request, $id)
{
    $request->validate([
        'old_password' => 'required',
        'player_password' => 'required|confirmed',
    ]);

    $player = Player::find($id);

    if (!$player) {
        return redirect()->back()->with('error', 'Player not found.');
    }

    if (!Hash::check($request->old_password, $player->player_password)) {
        return redirect()->back()->with('error', 'Old password is incorrect.');
    }

    $player->player_password = Hash::make($request->player_password);
    $player->save();

    return redirect()->back()->with('success', 'Player password updated successfully.');
}
}
