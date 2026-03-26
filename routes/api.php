<?php

use App\Http\Controllers\DistributorController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GamesController;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/player-balance/{id}',function($id){
    $player = Player::find($id);
    return response()->json(['player_coins' => $player->player_coins]);
})->middleware('auth-middleware');

Route::get('/player/id', function () {
    return response()->json([
        'player_id' => auth()->guard('player')->check() ? auth()->guard('player')->user()->p_id : null
    ]);
});

Route::post('/update-player-balance/{id}', [GamesController::class, 'updateBalance']);
