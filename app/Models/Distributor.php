<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Distributor extends Authenticatable
{
    use HasFactory;

    protected $table = 'distributors';
    protected $primaryKey = 'd_id';
    protected $guard = 'distributor';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($distributor) {
            $lastDistributor = Distributor::latest('d_id')->first();

            $number = $lastDistributor ? $lastDistributor->d_id + 1 : 1;

            $distributor->distributor_id = 'CashPot-Distributor-' . $number;
        });
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function agents()
    {
        return $this->hasMany(Agent::class, 'd_id', 'd_id');
    }

    protected $casts = [
        'distributor_coins' => 'integer',
    ];

    protected $hidden = [
        'distributor_password',
    ];

    public function getAuthPassword()
    {
        return $this->distributor_password;
    }
    
    

}
