<?php

namespace App\Http\Requests;

use App\Support\EnvLogger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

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
            'status.in' => 'The status must be one of the following: active, inactive, or suspended.',            'address.string' => 'The address must be a valid string.',
            'city.string' => 'The city must be a valid string.',
            'state.string' => 'The state must be a valid string.',
            'vehicle_make.string' => 'The vehicle make must be a valid string.',
            'vehicle_model.string' => 'The vehicle model must be a valid string.',
            'vehicle_plate.string' => 'The vehicle plate must be a valid string.',
        ];
    }

    /**
     * Prepare the data for validation.
     * Normalize incoming JSON payloads that may use a `data` wrapper or camelCase keys.
     */
    protected function prepareForValidation(): void
    {
        // Log raw request content for debugging
        try {
            $raw = $this->getContent();
            // Raw content captured for local/testing debugging only
            EnvLogger::debug('Raw request content: '.$raw);
        } catch (\Throwable $e) {
            // ignore if getContent fails in some environments
        }

        // Try decoding raw JSON body first (handles piped input in PowerShell)
        $payload = [];
        if (! empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && ! empty($decoded)) {
                $payload = $decoded;
            }
        }

        // Fallback to json()->all() then all()
        if (empty($payload)) {
            $payload = $this->json()->all() ?: $this->all();
        }

        // If payload uses a top-level `data` wrapper, unwrap it
        if (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        // Map common camelCase keys to snake_case expected by validation and models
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

        // Merge normalized input back into the request so validation sees the correct keys
        if (! empty($normalized)) {
            $this->merge($normalized);
            // keep merge debug-level only in local/testing
            EnvLogger::debug('Merged normalized input for validation', $normalized);
        }
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Log validated fields at debug level in local/testing only
        EnvLogger::debug('Fields passing validation', $validated);

        return $validated;
    }
}
