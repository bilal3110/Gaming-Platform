<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class GamesController extends Controller
{
    public function updateBalance(Request $request, $id) {
        $player = Player::find($id);
        
        if (!$player) {
            return response()->json(['success' => false, 'message' => 'Player not found'], 404);
        }
    
        $newBalance = $request->input('player_coins'); 
    
        if ($newBalance < 0) {
            return response()->json(['success' => false, 'message' => 'Invalid balance'], 400);
        }
    
        $player->player_coins = $newBalance;
        $player->save();
    
        return response()->json(['success' => true, 'player_coins' => $player->player_coins]);
    }
}
