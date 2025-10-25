<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = "vehicles";

    protected $fillable = [
        'type',
        'max_passenger',
        'checked_luggage',
        'hand_luggage',
        'price',
       
    ];

}
