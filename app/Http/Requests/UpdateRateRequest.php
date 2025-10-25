<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRateRequest extends FormRequest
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
            'pickup_from'=>'required|string',
            'destination'=>'required|string',
            '1pax'=>'required|string',
            '2pax'=>'required|string',
            '3pax'=>'required|string',
            '4pax'=>'required|string',
            '5pax'=>'required|string',
            '6pax'=>'required|string',
            '7pax'=>'required|string',
            '8pax'=>'required|string',
        ];
    }
}
