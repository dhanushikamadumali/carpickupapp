<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Ratesone extends Model
{
     protected $table="ratesones";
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
      return DB::table('ratesones')
          ->select(
              'ratesones.*',      
          )                  
          ->where('ratesones.id', '=', $id)           
          ->get();
  }
}
