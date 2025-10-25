<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Rate extends Model
{
    protected $table="rates";
    protected $fillable = [
        'pickup_from',
        'destination',
        '1pax',
        '2pax',
        '3pax',
        '4pax',
        '5pax',
        '6pax',
        '7pax',
        '8pax',
    ];

    public static function editratedetailsbyid($id)
    {
        return DB::table('rates')
            ->select(
                'rates.*',      
            )                  
            ->where('rates.id', '=', $id)           
            ->get();
    }
}
