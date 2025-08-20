<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check(); // Allow only authenticated users
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'licence_number' => 'required|string|unique:drivers,licence_number',
            'phone_number' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'vehicle_make' => 'required|string',
            'vehicle_model' => 'required|string',
            'vehicle_plate' => 'required|string',
            'status' => 'required|string|in:active,inactive,suspended',
        ];
    }

    public function messages(): array
    {
        return [
            'licence_number.required' => 'The licence number is required.',
            'licence_number.unique' => 'The licence number must be unique.',
            'phone_number.required' => 'The phone number is required.',
            'address.required' => 'The address is required.',
            'city.required' => 'The city is required.',
            'state.required' => 'The state is required.',
            'vehicle_make.required' => 'The vehicle make is required.',
            'vehicle_model.required' => 'The vehicle model is required.',
            'vehicle_plate.required' => 'The vehicle plate is required.',
            'status.required' => 'The status is required.',
            'status.in' => 'The status must be one of the following: active, inactive, or suspended.',
        ];
    }

    /**
     * Optionally stop on first validation failure.
     */
    // protected $stopOnFirstFailure = true;

    /**
     * Optionally customize redirect location on validation failure.
     */
    // protected $redirect = '/drivers/create';
}
