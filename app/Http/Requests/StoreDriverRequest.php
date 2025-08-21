<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Support\EnvLogger;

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
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'vehicle_make' => 'required|string',
            'vehicle_model' => 'required|string',
            'vehicle_plate' => 'required|string',
            'status' => 'required|string|in:active,inactive,suspended',
        ];
    }

    /**
     * Prepare the data for validation.
     * Normalize incoming JSON payloads that may use a `data` wrapper or camelCase keys.
     */
    protected function prepareForValidation(): void
    {
        // Try to capture raw body first (handles piped input)
        $raw = null;
        try {
            $raw = $this->getContent();
            EnvLogger::debug('Raw request content captured for store');
        } catch (\Throwable $e) {
            // ignore in environments where getContent may not be available
        }

        $payload = [];
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && !empty($decoded)) {
                $payload = $decoded;
            }
        }

        // Fallback to json() and all()
        if (empty($payload)) {
            $payload = $this->json()->all() ?: $this->all();
        }

        // unwrap `data` wrapper
        if (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        // map common camelCase to snake_case
        $map = [
            'licenceNumber' => 'licence_number',
            'vehicleMake' => 'vehicle_make',
            'vehicleModel' => 'vehicle_model',
            'vehiclePlate' => 'vehicle_plate',
        ];

        $normalized = [];
        foreach ($payload as $key => $value) {
            if (isset($map[$key])) {
                $normalized[$map[$key]] = $value;
            } else {
                $normalized[$key] = $value;
            }
        }

        if (!empty($normalized)) {
            $this->merge($normalized);
            EnvLogger::debug('Merged normalized input for StoreDriverRequest', $normalized);
        }
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        EnvLogger::debug('StoreDriverRequest validated fields', $validated);

        return $validated;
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
