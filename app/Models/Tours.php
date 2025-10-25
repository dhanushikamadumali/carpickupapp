<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Tours extends Model
{
      protected $table="tours";
    protected $fillable = [
            'pickup_location',
            'tour',             
            '1pax_3h_pr',
            '1pax_3h_to',
            '1pax_4h_pr',
            '1pax_4h_to',
            '1pax_5h_pr',
            '1pax_5h_to',
            '1pax_6h_pr',
            '1pax_6h_to',
            '1pax_7h_pr',
            '1pax_7h_to',
            '1pax_8h_pr',
            '1pax_8h_to',
            '1pax_9h_pr',
            '1pax_9h_to',
            '1pax_10h_pr',
            '1pax_10h_to',
            '1pax_dh_pr',
            '1pax_dh_to',
            '1pax_ow_pr',
            '1pax_ow_to',
            '1pax_rw_pr',
            '1pax_rw_to',
    ];
   public static function edittourdetailsbyid($id)
  {
      return DB::table('tours')
          ->select(
              'tours.*',      
          )                  
          ->where('tours.id', '=', $id)           
          ->get();
  }
}
