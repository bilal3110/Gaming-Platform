<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bannner extends Model
{
    use HasFactory;
    protected $table = 'banners';
    protected $primaryKey = 'banner_id';
}
