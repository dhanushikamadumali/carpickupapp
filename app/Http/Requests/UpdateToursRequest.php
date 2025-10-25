<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateToursRequest extends FormRequest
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
               'pickup_location' => 'required|string|max:255',
            'tour' => 'required|string|max:255',

            // // Validate hourly rates (can be nullable but must be numeric if present)
            '1pax_3h_pr' => 'nullable',
            '1pax_3h_to' => 'nullable',
            '1pax_4h_pr' => 'nullable',
            '1pax_4h_to' => 'nullable',
            '1pax_5h_pr' => 'nullable',
            '1pax_5h_to' => 'nullable',
            '1pax_6h_pr' => 'nullable',
            '1pax_6h_to' => 'nullable',
            '1pax_7h_pr' => 'nullable',
            '1pax_7h_to' => 'nullable',
            '1pax_8h_pr' => 'nullable',
            '1pax_8h_to' => 'nullable',
            '1pax_9h_pr' => 'nullable',
            '1pax_9h_to' => 'nullable',
            '1pax_10h_pr' => 'nullable',
            '1pax_10h_to' => 'nullable',
            '1pax_dh_pr' => 'nullable',
            '1pax_dh_to' => 'nullable',
            '1pax_ow_pr' => 'nullable',
            '1pax_ow_to' => 'nullable',
            '1pax_rw_pr' => 'nullable',
            '1pax_rw_to' => 'nullable',
        ];
    }
}
