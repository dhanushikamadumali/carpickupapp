<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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
            'payment_method'=> 'required',
            'boosterseats' => 'nullable',
            'childseats' => 'nullable'
        ];
    }
}
