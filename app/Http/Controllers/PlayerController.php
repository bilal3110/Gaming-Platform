<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Player;
use App\Models\Recharge;
use Auth;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $agents = null;
        $players = null;
        $search = $request->input('search');
    
        if (auth()->guard('agent')->check()) {
            $agentID = auth()->guard('agent')->user()->a_id;
            $playersQuery = Player::where('a_id', $agentID);
    
            if ($search) {
                $playersQuery->where(function ($q) use ($search) {
                    $q->where('player_id', 'LIKE', '%' . $search . '%')
                      ->orWhere('player_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('player_status', 'LIKE', '%' . $search . '%');
                });
            }
            $players = $playersQuery->latest()->paginate(10);
            $agents = null;
        } else {
            $agents = Agent::all();
            $playersQuery = Player::query();
    
            if ($search) {
                $playersQuery->where(function ($q) use ($search) {
                    $q->where('player_id', 'LIKE', '%' . $search . '%')
                      ->orWhere('player_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('player_status', 'LIKE', '%' . $search . '%');
                });
            }
            $players = $playersQuery->latest()->paginate(10);
        }
    
        return view('dashboard.player', compact('agents', 'players', 'search'));
    }
    

    public function addPlayer(Request $request)
    {
        $request->validate([
            'a_id' => 'required| exists:agent,a_id',
            'player_name' => 'required',
            'player_password' => 'required',
        ]);

        $player = new Player();
        $player->a_id = $request->a_id;
        $player->player_name = $request->player_name;
        $player->player_password = bcrypt($request->player_password);
        $player->save();

        if ($player) {
            return redirect()->back()->with('success', 'Player Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Player Not Added');
        }
    }

    public function updatePlayerStatus($id)
    {
        $player = Player::find($id);
        $player->player_status = $player->player_status == 1 ? 0 : 1;
        $player->save();
        return redirect()->back()->with('success', 'Player Status Updated Successfully');
    }

    public function viewPlayer($id)
    {
        $player = Player::find($id);
        return view('dashboard.update-player', compact('player'));
    }

    public function updatePlayerpassword(Request $request, $id)
    {
        $request->validate([
            'player_password' => 'required',
        ]);
        $player = Player::find($id);
        $player->player_password = bcrypt($request->player_password);
        $player->save();
        return redirect()->back()->with('success', 'Player Password Updated Successfully');
    }

    public function addPlayerCoins(Request $request, $id)
    {
        $request->validate([
            'player_coins' => 'required|numeric|min:1',
        ]);
    
        $player = Player::find($id);
        if (!$player) {
            return back()->with('error', 'Player Not Found');
        }
    
        $agent = Agent::find($player->a_id);
        if (!$agent) {
            return back()->with('error', 'Agent Not Found');
        }
    
        if ($agent->agent_coins < $request->player_coins) {
            return back()->with('error', 'Insufficient Agent Coins');
        }
    
        $agent->agent_coins -= $request->player_coins;
        $agent->save();
    
        $player->player_coins += $request->player_coins;
        $player->save();
    
        $guards = ['admin', 'distributor', 'agent'];
        $user = null;
        $userIP = $request->ip();
    
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = $guard;
                break;
            }
        }
    
        $recharge = new Recharge();
        $recharge->recharge_id = $player->player_id; 
        $recharge->recharge_by = $user;
        $recharge->recharge_ip = $userIP;
        $recharge->recharge_coins = $request->player_coins;
        $recharge->save();
    
        return back()->with('success', 'Player Coins Added Successfully');
    }
    
}

