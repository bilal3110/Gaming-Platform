<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthControler;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\PlayerController;
use App\Models\Player;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

//<---------------------------- Admin Routes ------------------------->
Route::middleware(['auth-middleware'])->group(function () {
Route::get('/cashpot/dashboard', [AdminController::class, 'index'])->name('dashboard');
Route::post('/add-admin',[AdminController::class,'addAdmin'])->name('add-admin');
Route::get('/settings',[AdminController::class,'viewSettings'])->name('settings');
Route::post('/admin/update/password/{id}',[AdminController::class,'updatePassword'])->name('updateAdminPassword');
Route::post('/admin/update/settings/game',[AdminController::class,'insertSettings'])->name('insertSettings');
Route::get('admin/banners',[AdminController::class,'viewBanners'])->name('viewBanners');
Route::post('admin/game/banners',[AdminController::class,'insertGameBanner'])->name('insertGameBanner');
Route::get('admin/game/banner/delete/{id}',[AdminController::class,'delGameBanner'])->name('delGameBanner');
Route::get('admin/notification',[AdminController::class,'viewNotification'])->name('viewNotification');
Route::post('admin/notification',[AdminController::class,'insertNotification'])->name('insertNotification');
Route::get('admin/notification/delete/{id}',[AdminController::class,'delNotification'])->name('delNotification');
});

//<--------------------------Auth Routes-------------------------------->
Route::get('/login/Page',[AdminController::class,'loginPage'])->name('loginPage');
Route::post('/login', [AuthControler::class, 'login'])->name('login');
Route::post('/logout', [AuthControler::class, 'logout'])->name('logout')->middleware('auth-middleware');

//<-------------------------Distriutor Routes------------------------>
Route::middleware(['auth-middleware'])->group(function () {
Route::get('/distributor',[DistributorController::class,'distributor'])->name('distributor');
Route::post('/distributor/add',[DistributorController::class,'addDist'])->name('add-dist');
Route::get('/distributor/update-status/{id}',[DistributorController::class,'updateStatus'])->name('update-status');
Route::get('/distributor/view/{id}',[DistributorController::class,'viewDistributor'])->name('view-distributor');
Route::post('/distributor/update-password/{id}',[DistributorController::class,'updatePassword'])->name('update-password');
Route::get('/distributor/recharge/history',[DistributorController::class,'viewRecharge'])->name('viewRecharge');
Route::post('distributor/add/coins/{id}',[DistributorController::class,'addCoins'])->name('add-coins');
Route::get('/distributor/redeem/history',[DistributorController::class,'viewRedeem'])->name('viewRedeem');
Route::post('distributor/redeem/coins/{id}',[DistributorController::class,'redeemCoins'])->name('redeem-Coins');
});

//<-------------------------Agent Routes------------------------>
Route::middleware(['auth-middleware'])->group(function () {
Route::get('/agent',[AgentController::class,'index'])->name('agent');
Route::post('/agent/add',[AgentController::class,'addAgent'])->name('add-agent');
Route::get('/agent/update-status/{id}',[AgentController::class,'updateStatus'])->name('update-agent-status');
Route::get('/agent/view/{id}',[AgentController::class,'viewAgent'])->name('viewAgent');
Route::post('/agent/update-password/{id}',[AgentController::class,'updatePassword'])->name('updatepasswordAgent');
Route::post('agent/add/coins/{id}',[AgentController::class,'addCoins'])->name('addagentCoins');
Route::post('agent/redeem/coins/{id}',[AgentController::class,'redeemAgentCoins'])->name('redeemAgentCoins');
});


//<--------------------------- Player Routes ------------------------->
Route::middleware(['auth-middleware'])->group(function () {
Route::get('/player',[PlayerController::class,'index'])->name('player');
Route::post('/player/add',[PlayerController::class,'addPlayer'])->name('add-player');
Route::get('/player/update-status/{id}',[PlayerController::class,'updatePlayerStatus'])->name('updatePlayerStatus');
Route::get('/player/view/{id}',[PlayerController::class,'viewPlayer'])->name('viewPlayer');
Route::post('/player/update-password/{id}',[PlayerController::class,'updatePlayerpassword'])->name('updatePlayerpassword');
Route::post('player/add/coins/{id}',[PlayerController::class,'addPlayerCoins'])->name('addPlayerCoins');
});


//<---------------------------- Frontend Routes --------------------------->
Route::get('/',[FrontendController::class,'index'])->name('game')->middleware('auth-middleware');
Route::post('/game/password/update/{id}',[FrontendController::class,'updatePlayerPasswordUI'])->name('updatePlayerPasswordUI');
Route::get('/game/login',[FrontendController::class,'gameLoginPage'])->name('gameLoginPage');
Route::post('game/login',[FrontendController::class,'gameLogin'])->name('gameLogin');
Route::get('/game/logout',[FrontendController::class,'logout'])->name('gamelogout');



Route::get('/player/id', function () {
    return response()->json([
        'player_id' => auth()->guard('player')->check() ? auth()->guard('player')->user()->p_id : null
    ]);
})->middleware('auth-middleware');
Route::get('/player-balance/{id}',function($id){
    $player = Player::find($id);
    return response()->json(['player_coins' => $player->player_coins]);
})->middleware('auth-middleware');
