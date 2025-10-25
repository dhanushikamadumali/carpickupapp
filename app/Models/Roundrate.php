<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Roundrate extends Model
{
    protected $table="roundrates";
    protected $fillable = [
        'pickup_from',
        'destination',
         '1paxcar',
            '1paxvan',
            '2paxcar',
            '2paxvan',
           '3paxcar',
            '3paxvan',
            '4paxvan',
           '5paxvan',
            '6paxvan',
            '7paxvan',
            '8paxvan',
    ];

    public static function editratedetailsbyid($id)
    {
        return DB::table('roundrates')
            ->select(
                'roundrates.*',      
            )                  
            ->where('roundrates.id', '=', $id)           
            ->get();
    }
}
