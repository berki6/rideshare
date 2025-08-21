<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Support\EnvLogger;

class UpdateDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $driver = $this->route('driver'); // Get the driver from the route
        return Auth::user()->id === $driver->user_id; // Allow only if the user owns the driver
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $driverId = $this->route('driver')->id; // Get the current driver's ID

        // Log all input data in non-production environments only
        EnvLogger::debug('All input data', $this->all());

        return [
            'name' => 'sometimes|string|nullable',
            'licence_number' => "sometimes|string|unique:drivers,licence_number,{$driverId}",
            'phone_number' => 'sometimes|string|nullable',
            'address' => 'sometimes|string|nullable',
            'city' => 'sometimes|string|nullable',
            'state' => 'sometimes|string|nullable',
            'vehicle_make' => 'sometimes|string|nullable',
            'vehicle_model' => 'sometimes|string|nullable',
            'vehicle_plate' => 'sometimes|string|nullable',
            'status' => 'sometimes|string|in:active,inactive,suspended',
        ];
    }

    /**
     * Get the custom validation messages for the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'licence_number.unique' => 'The licence number must be unique.',
            'status.in' => 'The status must be one of the following: active, inactive, or suspended.',
            'phone_number.string' => 'The phone number must be a valid string.',
            'address.string' => 'The address must be a valid string.',
            'city.string' => 'The city must be a valid string.',
            'state.string' => 'The state must be a valid string.',
            'vehicle_make.string' => 'The vehicle make must be a valid string.',
            'vehicle_model.string' => 'The vehicle model must be a valid string.',
            'vehicle_plate.string' => 'The vehicle plate must be a valid string.',
        ];
    }
}
