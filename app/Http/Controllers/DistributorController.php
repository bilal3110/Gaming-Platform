<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Distributor;
use App\Models\Player;
use App\Models\Recharge;
use App\Models\Redeem;
use Auth;
use Illuminate\Http\Request;

class DistributorController extends Controller
{

    public function index()
    {
        return view('dashboard.index');
    }

    public function distributor(Request $request)
    {
        $search = $request->input('search');
        $query = Distributor::query();
        if($search)
        {
            $query->where('distributor_name','Like','%' . $search . '%')
            ->orWhere('distributor_id','Like','%' . $search . '%')
            ->orWhere('distributor_status','Like','%' . $search . '%');
        }
        $distributors = $query->latest()->paginate(10)->appends(['search' => $search]);
        return view('dashboard.distributor', compact('distributors','search'));
    }

    public function addDist(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:admin,admin_id',
            'distributor_name' => ['required', 'string', 'max:255'],
            'distributor_password' => 'required|max:8',
        ]);

        $dist = new Distributor();
        $dist->admin_id = $request->admin_id;
        $dist->distributor_name = $request->distributor_name;
        $dist->distributor_password = bcrypt($request->distributor_password);
        $dist->save();
        return redirect()->back()->with('success', 'Distributor Added Successfully');
    }

    public function updateStatus($id)
    {
        $distributor = Distributor::find($id);
        if ($distributor->distributor_status == 1) {
            $distributor->distributor_status = 0;
        } else {
            $distributor->distributor_status = 1;
        }
        $distributor->save();
        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function viewDistributor($id)
    {
        $distributor = Distributor::find($id);
        return view('dashboard.update-distributor', compact('distributor'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'distributor_password' => 'required|max:8',
        ]);

        $distributor = Distributor::find($id);
        $distributor->distributor_password = bcrypt($request->distributor_password);
        $distributor->save();
        return redirect()->back()->with('success', 'Password Updated Successfully');
    }

    public function viewRecharge(Request $request)
    {
        $search = $request->input('search');
        $query = Recharge::query();
    
        if (Auth::guard('admin')->check()) {
        } elseif (Auth::guard('distributor')->check()) {
            $user = Auth::guard('distributor')->user();
            if ($user) {
                $agentIds = Agent::where('d_id', $user->d_id)->pluck('agent_id');
    
                $playerIds = Player::whereIn('a_id', $agentIds)->pluck('player_id');
    
                $query->whereIn('recharge_id', $agentIds)->orWhereIn('recharge_id', $playerIds);
            }
        } elseif (Auth::guard('agent')->check()) {
            $user = Auth::guard('agent')->user();
            if ($user) {
                $playerIds = Player::where('a_id', $user->a_id)->pluck('player_id');
    
                $query->whereIn('recharge_id', $playerIds);
            }
        }
    
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('recharge_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('recharge_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('recharge_ip', 'LIKE', '%' . $search . '%')
                    ->orWhere('created_at', 'LIKE', '%' . $search . '%');
            });
        }
    
        $recharges = $query->latest()->paginate(10)->appends(['search' => $search]);
    
        return view('dashboard.recharge', compact('recharges', 'search'));
    }

    public function addCoins(Request $request, $id)
    {
        $request->validate([
            'distributor_coins' => 'required|numeric',
        ]);
    
        $distributor = Distributor::find($id);
        if (!$distributor) {
            return redirect()->back()->with('error', 'Distributor not found.');
        }
    
        $distributor->distributor_coins += $request->distributor_coins;
        $distributor->save();
    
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
        $recharge->recharge_id = $distributor->distributor_id;
        $recharge->recharge_by = $user;
        $recharge->recharge_ip = $userIP;
        $recharge->recharge_coins = $request->distributor_coins;
        $recharge->save();
    
        return redirect()->back()->with('success', 'Coins Added Successfully');
    }
    
    public function viewRedeem(Request $request)
    {
        $search = $request->input('search');
        $query = Redeem::query();
    
        if (Auth::guard('admin')->check()) {
        } elseif (Auth::guard('distributor')->check()) {
            $user = Auth::guard('distributor')->user();
            if ($user) {
                $query->whereIn('redeem_id', Agent::where('d_id', $user->d_id)->pluck('agent_id'));
            }
        } elseif (Auth::guard('agent')->check()) {
            $user = Auth::guard('agent')->user();
            if ($user) {
                $query->whereIn('redeem_id', Player::where('a_id', $user->a_id)->pluck('player_id'));
            }
        }
    
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('redeem_id', 'LIKE', '%' . $search . '%')
                  ->orWhere('redeem_by', 'LIKE', '%' . $search . '%')
                  ->orWhere('redeem_ip', 'LIKE', '%' . $search . '%')
                  ->orWhere('created_at', 'LIKE', '%' . $search . '%');
            });
        }
    
        $redeems = $query->latest()->paginate(10)->appends(['search' => $search]);
    
        return view('dashboard.redeem', compact('redeems', 'search'));
    }

    public function redeemCoins(Request $request, $id)
    {
        $request->validate([
            'distributor_coins' => 'required|numeric|min:1',
        ]);
    
        $distributor = Distributor::find($id);
        if (!$distributor) {
            return redirect()->back()->with('error', 'Distributor not found.');
        }
    
        if ($distributor->distributor_coins < $request->distributor_coins) {
            return redirect()->back()->with('error', 'Not enough coins to redeem.');
        }
    
        $distributor->distributor_coins -= $request->distributor_coins;
        $distributor->save();
    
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
        $redeem->redeem_id = $distributor->distributor_id;
        $redeem->redeem_by = $user;
        $redeem->redeem_ip = $userIP;
        $redeem->redeem_coins = -$request->distributor_coins; 
        $redeem->save();
    
        return redirect()->back()->with('success', 'Coins Redeemed Successfully');
    }
}
