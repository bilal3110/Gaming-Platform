<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Agent extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'd_id',
        'agent_name',
        'agent_id',
        'agent_password',
        'agent_coins',
        'agent_status',
    ];
    protected $primaryKey = 'a_id';
    protected $table = 'agent';
    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'd_id', 'd_id');
    }

    public function player()
    {
        return $this->hasMany(Player::class, 'a_id', 'a_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            $lastagent = Agent::latest('a_id')->first();

            $number = $lastagent ? $lastagent->a_id + 1 : 1;

            $agent->agent_id = 'CashPot-Agent-' . $number;
        });
    }

    protected $hidden = [
        'agent_password',
    ];

    public function getAuthPassword()
    {
        return $this->agent_password;
    }

}
