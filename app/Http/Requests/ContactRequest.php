<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
        // Fetch valid sqm options dynamically from your config/company.php file
        $minAllowedSqm = config('company.sqm', 20);

        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]*$/', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            
            // Validates the "id:price" format (e.g., "14:150" or "2:49.99")
            'service_dropdown' => [
                'required', 
                'string', 
                'regex:/^\d+:\d+(\.\d{1,2})?$/'
            ],
            
            // Ensures the submitted sqm matches the allowed values set in config/company.php
            'sqm' => [
                'required', 
                'numeric',
                "min:{$minAllowedSqm}"
            ],
            
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $minAllowedSqm = config('company.sqm', 20);
        return [
            'service_dropdown.regex' => 'The selected service selection format is invalid.',
            'sqm.min' => "The square meter area must be at least {$minAllowedSqm} sqm.",
        ];
    }
}
