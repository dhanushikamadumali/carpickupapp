<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pickup_location' => 'nullable',
            'drop_location' => 'nullable', 
            'pickup_date' => 'nullable',
            'pickup_time'=>'nullable',                    
            'audult_count' => 'nullable',
            'child_count'=> 'nullable',
            'lauggage_count' =>'nullable',
            'hand_luggage_count' => 'nullable',
            'vehicle_type' => 'nullable',
            'arrival_flight_no' => 'nullable',
            'arrival_flight_from' => 'nullable',
            'departure_flight_no' => 'nullable',
            'departure_flight_to' => 'nullable',
            'description' => 'nullable',
            'customer_id' => 'nullable',
            'total_rate' => 'nullable',
            'status' => 'nullable',
            'payment_method' => 'required',
            'boosterseats' => 'nullable',
            'childseats' => 'nullable',
                'return_pickup_location'=> 'nullable',
                'return_destination'=> 'nullable',
                'return_pickup_date'=> 'nullable',
               'roundtrippickup_time'=> 'nullable',
              'return_arrival_flight_no'=> 'nullable',
               'return_arrival_flight_from'=> 'nullable',
                'return_departure_flight_no'=> 'nullable',
              'return_departure_flight_to'=> 'nullable',
                'return_disney_paris_pickupaddress'=> 'nullable',
               'return_destination_address'=> 'nullable',
               'return_special_notes_to_the_driver'=> 'nullable',

             'arrival_destination_address'=> 'nullable',
              'pickup_address'=> 'nullable',
               'destination_address'=> 'nullable',
                'paris_city_pickup_locaion_address'=> 'nullable',
                'departure_train_station'=> 'nullable',
                'departure_train_going_to'=> 'nullable',
             'departure_train_no'=> 'nullable',



             'tour_checkbox'=> 'nullable',
                'tour_pickup'=> 'nullable',
               'tourdrop_location'=> 'nullable',
                'hours'=> 'nullable',
               'tours'=> 'nullable',

                'touraudult_count'=> 'nullable',
                'tourchild_count'=> 'nullable',
               'tourchildseats'=> 'nullable',
                'tourboosterseats'=> 'nullable',

                   'tour_lauggage_count'=> 'nullable',
                'tour_hand_luggage_count'=> 'nullable',
               'tour_pickup_date'=> 'nullable',
               'tourpickup_time'=> 'nullable',
                'tour_pickupaddress'=> 'nullable',

                  'tour_special_notes_to_the_driver'=> 'nullable',

        ];
    }
}
