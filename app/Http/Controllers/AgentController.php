<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Distributor;
use App\Models\Recharge;
use App\Models\Redeem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $distributors = null;
        $agents = null;
    
        if (auth()->guard('distributor')->check()) {
            $distributorId = auth()->guard('distributor')->user()->d_id;
            $agentsQuery = Agent::where('d_id', $distributorId); // Only fetch assigned agents
    
            if ($search) {
                $agentsQuery->where(function ($q) use ($search) {
                    $q->where('agent_id', 'LIKE', '%' . $search . '%')
                      ->orWhere('agent_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('agent_status', 'LIKE', '%' . $search . '%');
                });
            }
    
            $agents = $agentsQuery->latest()->paginate(10);
        } else { // Admin access
            $distributors = Distributor::all();
            $agentsQuery = Agent::query();
    
            if ($search) {
                $agentsQuery->where(function ($q) use ($search) {
                    $q->where('agent_id', 'LIKE', '%' . $search . '%')
                      ->orWhere('agent_name', 'LIKE', '%' . $search . '%')
                      ->orWhere('agent_status', 'LIKE', '%' . $search . '%');
                });
            }
    
            $agents = $agentsQuery->latest()->paginate(10);
        }
    
        return view('dashboard.agent', compact('distributors', 'agents', 'search'));
    }
    

    public function addAgent(Request $request)
    {
        $request->validate([
            'd_id' => 'required|exists:distributors,d_id',
            'agent_name' => 'required',
            'agent_password' => 'required',
        ]);

        $agent = new Agent();
        $agent->d_id = $request->d_id;
        $agent->agent_name = $request->agent_name;
        $agent->agent_password = bcrypt($request->agent_password);
        $agent->save();

        if ($agent) {
            return back()->with('success', 'Agent added successfully');
        } else {
            return back()->with('error', 'Agent not added');
        }
    }

    public function updateStatus($id)
    {
        $agent = Agent::find($id);
        if ($agent->agent_status == 1) {
            $agent->agent_status = 0;
        } else {
            $agent->agent_status = 1;
        }
        $agent->save();
        return back()->with('success', 'Status updated successfully');
    }

    public function viewAgent($id)
    {
        $agent = Agent::find($id);
        return view('dashboard.update-agent', compact('agent'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'agent_password' => 'required',
        ]);
        $agent = Agent::find($id);
        $agent->agent_password = bcrypt($request->agent_password);
        $agent->save();
        return back()->with('success', 'Password updated successfully');
    }

    public function addCoins(Request $request, $id)
    {
        $request->validate([
            'agent_coins' => 'required|integer|min:1',
        ]);
    
        $agent = Agent::find($id);
        if (!$agent) {
            return back()->with('error', 'Agent not found.');
        }
    
        $distributor = Distributor::find($agent->d_id);
        if (!$distributor) {
            return back()->with('error', 'Distributor not found.');
        }
    
        if ($distributor->distributor_coins < $request->agent_coins) {
            return back()->with('error', 'Distributor does not have enough coins.');
        }
    
        $distributor->distributor_coins -= $request->agent_coins;
        $distributor->save();
    
        $agent->agent_coins += $request->agent_coins;
        $agent->save();
    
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
        $recharge->recharge_id = $agent->agent_id; 
        $recharge->recharge_by = $user;
        $recharge->recharge_ip = $userIP;
        $recharge->recharge_coins = $request->agent_coins;
        $recharge->save();
    
        return back()->with('success', 'Coins successfully added to the agent.');
    }
       
    public function redeemAgentCoins(Request $request, $id)
    {
        $request->validate([
            'agent_coins' => 'required|numeric|min:1',
        ]);
    
        $agent = Agent::find($id);
        if (!$agent) {
            return redirect()->back()->with('error', 'Agent not found.');
        }
    
        if ($agent->agent_coins < $request->agent_coins) {
            return redirect()->back()->with('error', 'Not enough coins to redeem.');
        }
    
        $agent->agent_coins -= $request->agent_coins;
        $agent->save();
    
        $guards = ['admin', 'distributor', 'agent'];
        $user = null;
        $userIP = $request->ip();
    
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = $guard;
                break;
            }
        }
    
        $redeem = new Redeem();
        $redeem->redeem_id = $agent->agent_id;
        $redeem->redeem_by = $user;
        $redeem->redeem_ip = $userIP;
        $redeem->redeem_coins = -$request->agent_coins; 
        $redeem->save();
    
        return redirect()->back()->with('success', 'Coins Redeemed Successfully');
    }

}
