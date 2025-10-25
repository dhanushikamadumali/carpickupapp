<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoundrateRequest extends FormRequest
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
               '1paxcar'=>'required|string',
              '1paxvan'=>'required|string',
            '2paxcar'=>'required|string',
              '2paxvan'=>'required|string',
            '3paxcar'=>'required|string',
              '3paxvan'=>'required|string',
            '4paxvan'=>'required|string',
            '5paxvan'=>'required|string',
            '6paxvan'=>'required|string',
            '7paxvan'=>'required|string',
            '8paxvan'=>'required|string',
        ];
    }
}
