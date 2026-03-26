<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Bannner;
use App\Models\Distributor;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Settings;
use Auth;
use DB;
use Hash;
use Illuminate\Http\Request;
use Log;

class AdminController extends Controller
{
    public function index()
    {
        $admin = Admin::paginate(5);
        $adminCount = Admin::count();
        $distributorCount = Distributor::count();
        $agentCount = null;
        $playerCount = null;
    
        if (auth()->guard('distributor')->check()) {
            $agentCount = Agent::where('d_id', auth()->guard('distributor')->user()->d_id)->count();
        }
    
        if (auth()->guard('agent')->check()) {
            $playerCount = Player::where('a_id', auth()->guard('agent')->user()->a_id)->count();
        }
    
        if (auth()->guard('admin')->check()) {
            $agentCount = Agent::count();
            $playerCount = Player::count();
        }
    
        return view('dashboard.index', compact('admin', 'adminCount', 'distributorCount', 'agentCount', 'playerCount'));
    }
    

    public function addAdmin(Request $request)
    {
        $admin = new Admin();
        $admin->admin_name = $request->admin_name;
        $admin->admin_username = $request->admin_username;
        $admin->admin_password = bcrypt($request->admin_password);
        $admin->save();
        return redirect()->back()->with('success', 'Admin added successfully');
    }

    public function updateAdmin(Request $request, $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return redirect()->back()->with('error', 'Admin not found');
        }
        $admin->admin_name = $request->admin_name;
        $admin->admin_username = $request->admin_username;
        $admin->admin_password = bcrypt($request->admin_password);
        $admin->save();
        return redirect()->back()->with('success', 'Admin updated successfully');
    }

    public function updatePassword(Request $request, $id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return redirect()->back()->with('error', 'Admin not found');
        }
        $admin->admin_password = bcrypt($request->admin_password);
        $admin->save();
        return redirect()->back()->with('success', 'Admin password updated successfully');
    }


    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('loginPage');
    }

    public function loginPage()
    {
        return view('dashboard.admin-login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'admin_username' => $request->admin_username,
            'password' => $request->password,
        ];

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }


    public function viewSettings()
    {
        $settings = Settings::first();
        return view('dashboard.settings', compact('settings'));
    }
    public function insertSettings(Request $request)
    {
        $request->validate([
            'admin_panel_name' => 'required',
            'game_name' => 'required',
            'game_logo' => 'nullable|mimes:png,jpg,jpeg|max:3072',
        ]);

        $settings = new Settings();

        if ($request->hasFile('game_logo')) {
            $fileName = time() . "-CashPot." . $request->file('game_logo')->getClientOriginalExtension();
            $request->file('game_logo')->storeAs('public/image', $fileName);
            $settings->game_logo = $fileName;
        }

        $settings->admin_panel_name = $request->admin_panel_name;
        $settings->game_name = $request->game_name;
        $settings->save();
        return back()->with('success', 'Settings saved successfully');
    }

    public function viewBanners()
    {
        $banners = Bannner::all();
        return view('dashboard.banners',compact('banners'));
    }

    public function insertGameBanner(Request $request)
    {
        $request->validate([
            'banner_img' => 'required|mimes:png,jpg,jpeg|max:3072',
        ]);
        $banner = new Bannner();

        if($request->hasFile('banner_img'))
        {
            $fileName = time() . "-CashPot." . $request->file('banner_img')->getClientOriginalExtension();
            $request->file('banner_img')->storeAs('public/image', $fileName);
            $banner->banner_img = $fileName;
        }
        $banner->save();
        return back()->with('success', 'Banner saved successfully');
    }

    public function delGameBanner($id)
    {
        $banner = Bannner::find($id);
        $banner->delete();
        return back()->with('success', 'Banner deleted successfully');
    }

    public function viewNotification()
    {
        $notifications = Notification::all();
        return view('dashboard.notification',compact('notifications'));
    }

    public function insertNotification(Request $request)
    {
        $request->validate([
            'n_img' => 'required|mimes:png,jpg,jpeg|max:3072',
        ]);
        $notification = new Notification();
        if($request->hasFile('n_img'))
        {
            $fileName = time() . "-CashPot." . $request->file('n_img')->getClientOriginalExtension();
            $request->file('n_img')->storeAs('public/image', $fileName);
            $notification->n_img = $fileName;
        }
        $notification->save();
        return back()->with('success', 'Notification saved successfully');
    }

    public function delNotification($id)
    {
        $notification = Notification::find($id);
        $notification->delete();
        return back()->with('success', 'Notification deleted successfully');
    }
}
