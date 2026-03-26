<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Player extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'a_id',
        'player_name',
        'player_id',
        'player_password',
        'player_coins',
        'player_status',
    ];

    protected $table = 'player';
    protected $primaryKey = 'p_id';

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'a_id', 'a_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($player) {
            $lastplayer = Player::latest('p_id')->first();

            $number = $lastplayer ? $lastplayer->p_id + 1 : 1;

            $player->player_id = 'CashPot-Player-' . $number;
        });
    }

    protected $hidden = [
        'player_password',
    ];

    public function getAuthPassword()
    {
        return $this->player_password;
    }
}
