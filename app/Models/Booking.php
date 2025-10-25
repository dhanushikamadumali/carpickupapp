<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $table = "bookings";

    protected $fillable = [
        'pickup_location',
        'drop_location',
        'pickup_date',
        'pickup_time',
        'audult_count',
        'child_count',
        'lauggage_count',
        'hand_luggage_count',        
        'arrival_flight_no',
        'arrival_flight_from',
        'departure_flight_no',
        'departure_flight_to',
        'description',
        'customer_id',
        'total_rate',
        'status',
        'payment_method',
        'car_count',
        'van_count',
        'childseats',
        'boosterseats',

            'round_trip',
            'return_pickup_location',
            'return_destination',
            'return_pickup_date',
           'roundtrippickup_time',
          'return_arrival_flight_no',
           'return_arrival_flight_from',
            'return_departure_flight_no',
          'return_departure_flight_to',
            'return_disney_paris_pickupaddress',
           'return_destination_address',
           'return_special_notes_to_the_driver',
            

           'arrival_destination_address',
          'pickup_address',
           'destination_address',
            'paris_city_pickup_locaion_address',
            'departure_train_station',
            'departure_train_going_to',
         'departure_train_no',

             'tour_checkbox',
            'tour_pickup',
           'tourdrop_location',
            'hours',
           'tours',

            'touraudult_count',
            'tourchild_count',           
           'tourchildseats',
            'tourboosterseats',

               'tour_lauggage_count',
            'tour_hand_luggage_count',
           'tour_pickup_date',
           'tourpickup_time',
            'tour_pickupaddress',

              'tour_special_notes_to_the_driver'


           ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public static function editbookingdetailsbyid($id)
    {
        return DB::table('bookings')
            ->select(
                'bookings.*',
                'customer.first_name',
                'customer.last_name',
                'customer.email',
                'customer.phone_no',
                'customer.id as customer_id',
                
            )
            ->join('customer', 'bookings.customer_id', '=', 'customer.id')          
            ->where('bookings.id', '=', $id)
            ->orderByDesc('bookings.id')
            ->get();
    }

    public static  function getfilterdatedetails($from_date, $to_date)
    {
        return DB::table('bookings')
            ->select( 'bookings.*', 'customer.first_name', 'customer.last_name', 'customer.email', 'customer.phone_no')
            ->join('customer', 'bookings.customer_id', '=', 'customer.id')
            ->whereDate('bookings.created_at', '>=', $from_date)
            ->whereDate('bookings.created_at', '<=', $to_date)
            ->orderByDesc('bookings.id')
            ->get();
    }

   

    //current month bookings count

    public static function currentmonthbookingreport($startOfMonth, $today)
    {
        return DB::table('bookings')
            ->select('bookings.id', 'bookings.pickup_location','bookings.drop_location','bookings.pickup_date','bookings.pickup_time','bookings.total_rate','bookings.payment_method', 'customer.first_name', 'customer.last_name', 'customer.email', 'customer.phone_no')
            ->join('customer', 'bookings.customer_id', '=', 'customer.id')
            ->whereBetween('bookings.created_at', [$startOfMonth, $today])
            ->orderByDesc('bookings.id')
            ->get();
    }

    public static function yearbookingreport($year)
    {
        return DB::table('bookings')
            ->select('bookings.id','bookings.pickup_location','bookings.drop_location', 'bookings.pickup_date','bookings.pickup_time','bookings.total_rate', 'customer.first_name', 'customer.last_name', 'customer.email', 'customer.phone_no')
            ->join('customer', 'bookings.customer_id', '=', 'customer.id')
            ->whereYear('bookings.created_at', '=',$year)
            ->orderByDesc('bookings.id')
            ->get();
    }

    // current month year booking count
    public static function currentmonthbookingcount($month, $year)
    {
        return Booking::whereMonth('created_at', '=', $month)->whereYear('created_at', '=', $year)->count();
    }
    // today incomming booking count
    public static function todaybookingcount($date)
    {
        return Booking::whereDate('created_at', '=', $date)->count();
    }
    // today outgoing booking count
    public static function todayoutgoingbookingcount($date)
    {
        return Booking::whereDate('parking_till_date', '=', $date)->count();
    }

    // today revenue
    public static function todayrevenue($date)
    {
        return Booking::selectRaw('sum(total_rate) as todayallrevenue')->whereDate('created_at', '=', $date)->first();
    }
    // month to date revenue
     public static function monthtodaterevenue($date,$startOfMonth)
     {
         return Booking::selectRaw('sum(total_rate) as monthtodatellrevenue')->whereBetween('created_at',[$startOfMonth,$date])->first();
     }
      // year revenue
      public static function yearrevenue($year)
      {
          return Booking::selectRaw('sum(total_rate) as yearallrevenue')->whereYear('created_at','=', $year)->first();
      }
      public static function todaybookingreport($today)
    {
      

        return DB::table('bookings')
            ->select(
                'bookings.id',
                'bookings.pickup_location',
                'bookings.drop_location',
                'bookings.pickup_date',
                'bookings.pickup_time',
                'bookings.total_rate',
                'customer.first_name',
                'customer.last_name',
                'customer.email',
                'customer.phone_no'
            )
            ->join(
                'customer',                      // correct plural table
                'bookings.customer_id', 
                '=', 
                'customer.id'
            )
            ->whereDate('bookings.created_at', $today)  // compare just the date part
            ->orderByDesc('bookings.id')
            ->get();
    }
    // get filte today regidterd booking
    public static  function getfiltertodayregisterdbooking($today)
    {
        return DB::table('bookings')
            ->select('bookings.id', 'bookings.pickup_location','bookings.drop_location','bookings.pickup_time','bookings.status','customer.first_name', 'customer.last_name', 'customer.email', 'customer.phone_no')
            ->join('customer', 'bookings.customer_id', '=', 'customer.id')
            ->whereDate('bookings.created_at', '=', $today)
            ->orderByDesc('bookings.created_at')
            ->get();
    }

     // current month repeate customer
    public static function currentmonthrepeatecustomer($startOfMonth,$today)
    {
        return Booking::whereBetween('created_at', [$startOfMonth, $today])
                        ->selectRaw('COUNT(*) as total_count')
                        ->groupByRaw('DAY(created_at), customer_id')
                        ->get();

    }

     // month to date booking count
    public static function monthlybookings($startOfMonth,$today)
    {
        return Booking::whereBetween('created_at', [$startOfMonth, $today])
                        ->selectRaw('DAY(created_at) as date, COUNT(*) as count')
                        ->groupByRaw('DAY(created_at)')
                        ->orderBy('date', 'asc')
                        ->get()
                        ->toArray();
    }

     // today income booking count
    public static function todayincomebookings($today)
    {
        return Booking::whereDate('created_at', $today)
                        ->selectRaw('DAYNAME(created_at) as date, COUNT(*) as count')
                        ->groupByRaw('DAYNAME(created_at)')
                        ->get()
                        ->toArray();
    }

      // month to date booking revenue
      public static function monthtodatebookingrevenue($startOfMonth,$today)
      {
         return Booking::whereBetween('created_at',[$startOfMonth,$today])
                         ->selectRaw('DAY(created_at) as date, sum(total_rate) as monthtodatellrevenue')
                         ->groupByRaw('DAY(created_at)')
                         ->get()
                         ->toArray();
      }

    // today revenue
    public static function todayincomerevenue($today)
    {
       return Booking::whereDate('created_at',$today)
                       ->selectRaw('DAYNAME(created_at) as date, sum(total_rate) as todayrevenue')
                       ->groupByRaw('DAYNAME(created_at)')
                       ->get()
                       ->toArray();
    }


}